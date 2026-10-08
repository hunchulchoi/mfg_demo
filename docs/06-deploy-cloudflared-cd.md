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
                  [mfg_demo_wp (wordpress:7.1-php8.3-apache)]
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

## 수동 재배포

- Portainer UI → Stacks → mfg_demo → Pull and redeploy
- 또는 스택 webhook URL에 `POST` (204 = 수락)

## 검증 (2026-10-08)

```bash
curl -sI https://mfg-demo.devfor.link/          # HTTP/2 200
docker inspect mfg_demo_wp --format '{{.State.Status}} {{.State.Health.Status}}'  # running healthy
```

- webhook 수동 POST → 204 → Portainer git pull → 이미지 pull → `mfg_demo_wp` 재생성 → healthy 확인
- 워크플로우: 태그 push 후 `docker logs portainer --since 5m | grep mfg`로 pull/deploy 로그 확인
