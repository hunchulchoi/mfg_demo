# 배포 — Cloudflare Tunnel + 태그 push 자동 리빌드

`mfg-demo.devfor.link` 운영 배포 파이프라인 (2026-10-08 검증 완료).

## 아키텍처

```
[브라우저] ──HTTPS──► [Cloudflare edge]
                        │ CNAME → tunnel `pianist` (51dea0da-ca10-4671-87d4-f604f41f75bb)
                        ▼
                  [cloudflared 컨테이너 (host network)]
                        │ ingress: mfg-demo.devfor.link → https://localhost:443 (noTLSVerify)
                        ▼
                  [Traefik v3 :443]
                        │ Host(`mfg-demo.devfor.link`), sablier-mfg-demo@file 미들웨어
                        ▼
                  [Sablier] — 유휴 시 stop / 요청 시 wakeup
                        ▼
                  [mfg_demo_wp (wordpress:7.1-php8.4-apache)]
                        │ mariadb_default 네트워크
                        ▼
                  [공용 MariaDB 11.4 — DB `mfg_demo`]
```

## Cloudflare Tunnel 설정

- 호스트 `~/.cloudflared/config.yml` ingress에 `mfg-demo.devfor.link → https://localhost:443` (`noTLSVerify: true`) 추가
- DNS 라우팅: `cloudflared tunnel route dns pianist mfg-demo.devfor.link`
  → Cloudflare DNS에 CNAME 자동 생성
- cloudflared는 `cloudflared` 컨테이너(host 네트워크)로 실행 — config 변경 후 `docker restart cloudflared`

## CD — 태그 push 시 자동 리빌드

```
git push origin main
git tag vX.Y.Z && git push origin vX.Y.Z
  → Forgejo repo webhook (id 2, events=push, branch_filter=refs/tags/*)
  → POST https://portainer.devfor.link/api/stacks/webhooks/<uuid>
  → Portainer stack 10 (mfg_demo) auto-update: git pull + 이미지 pull + 재배포
```

- Portainer 스택: `mfg_demo` (id 10), endpoint `local` (id 3)
- Git: `https://forgejo.dgst.me/choihunchul/mfg_demo`, ref `refs/heads/main`, compose `docker-compose.yml`
- AutoUpdate: webhook + `ForceUpdate=true` + `ForcePullImage=true`
  — 같은 커밋에 태그만 붙여도 재배포됨. 태그는 트리거일 뿐 배포 대상은 항상 main HEAD
- 스택 webhook URL의 `<uuid>`는 인증 없는 트리거 엔드포인트 — 외부 노출 금지
- 주의: `POST /api/stacks/{id}/git`은 body의 `env`를 통째로 교체 — API로 git 설정 변경 시 기존 `Env`를 GET해 그대로 포함할 것

## 테마 이미지 베이킹 (WSOD 해결, 2026-10-08)

Portainer Git 스택의 상대경로 bind mount는 **Portainer 컨테이너 내부 경로**로 해석되어
dockerd가 호스트에 빈 디렉토리를 생성·마운트한다. 활성 테마(hanmac-tech, 부모 kadence)가
빈 디렉토리가 되어 흰 화면(WSOD)이 발생했다. wp-motion과 동일하게 테마를 이미지에 베이크한다.

- `Dockerfile` — `wordpress:7.1-php8.4-apache` 베이스. wp-cli 바이너리 복사,
  kadence 부모 테마 다운로드(`KADENCE_VERSION` ARG, 현재 1.5.2),
  `wordpress/wp-content/themes/hanmac-tech` → `/usr/src/wordpress/wp-content/themes/`에 베이크.
- `docker/theme-init.sh` — ENTRYPOINT. 컨테이너 시작마다 베이크된 테마를
  `wp_data` 볼륨의 `wp-content/themes/`에 동기화 후 `docker-entrypoint.sh` 실행.
  볼륨이 이미 존재해도 재배포 시 최신 테마가 반영된다.
- `docker-compose.yml` — wordpress 서비스는 `build:` 만 지정하고 `image:` 이름은 두지 않는다.
  `image:` 를 지정하면 `docker compose pull`이 레지스트리 조회 시 `pull access denied`로
  실패해 Portainer 스택 업데이트가 build/up 전에 중단된다 (빌드 전용 서비스는 pull이 스킵됨).
- `docker-compose.override.yml` — 로컬 개발 전용. 테마 라이브 마운트.
  Portainer는 명시한 `docker-compose.yml`만 읽으므로 배포에 영향 없음.

## 수동 재배포

- Portainer UI → Stacks → mfg_demo → Pull and redeploy
- 또는 스택 webhook URL에 `POST` (204 = 수락)

## 검증 (2026-10-08)

```bash
curl -sI https://mfg-demo.devfor.link/          # HTTP/2 200 (실제 테마 HTML 렌더링)
docker inspect mfg_demo_wp --format '{{.State.Status}} {{.State.Health.Status}}'  # running healthy
```

- `v0.1.2` 태그 push → Forgejo webhook → Portainer git pull → `docker compose build`
  (`mfg_demo-wordpress` 이미지) → `mfg_demo_wp` 재생성 → healthy → 한맥테크 테마 렌더링 확인
- 최초 요청 시 Sablier wakeup 페이지가 잠시 표시될 수 있음 (컨테이너 기동 대기)
- 워크플로우: 태그 push 후 `docker logs portainer --since 5m | grep mfg`로 pull/build/deploy 로그 확인
