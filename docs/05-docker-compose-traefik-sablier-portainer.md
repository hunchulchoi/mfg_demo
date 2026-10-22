# Docker Compose, Traefik, Sablier 및 Portainer 배포 가이드

## 1. 개요
본 문서는 (주)한맥테크놀로지 B2B 웹사이트 데모(`mfg_demo`)의 운영/배포용 Docker Compose 구성과 Traefik 리버스 프록시, Sablier 자동 절전/기동, 공통 MariaDB 연동 및 Portainer 환경변수 주입 방식을 정의합니다.

---

## 2. 아키텍처 구성

```
[ 클라이언트 / 웹 브라우저 ]
          │ (HTTPS :443)
          ▼
   [ Traefik v3 ]
   - Host: mfg-demo.devfor.link
   - TLS: Let's Encrypt (DNS Cloudflare)
   - Middleware: sablier-mfg-demo@file
          │ (HTTP :80 / traefik_default)
          ▼
   [ Sablier v1.14 ] ──(Docker socket)──► 유휴 시 컨테이너 중지 / 요청 시 즉시 기동 (wakeup-ko 테마)
          │
          ▼
   [ WordPress 컨테이너 (mfg_demo_wp) ]
   - Image: wordpress:7.1-php8.4-apache
   - Volumes: wp_data (core), ./wordpress/wp-content/themes/hanmac-tech (theme)
          │ (TCP :3306 / mariadb_default)
          ▼
   [ 공통 MariaDB 11.4 (mariadb 컨테이너) ]
   - Database: mfg_demo
   - User: mfg_demo
```

---

## 3. 핵심 구성 요소

### 3.1 공통 MariaDB 네트워크 연동
- 개별 DB 컨테이너를 실행하지 않고 호스트의 공통 MariaDB 인스턴스(`mariadb`)를 사용합니다.
- MariaDB가 연결된 외부 브릿지 네트워크 `mariadb_default`를 `external: true`로 바인딩합니다.
- WordPress 서비스는 내부 DNS `mariadb:3306`을 통해 데이터베이스에 연결됩니다.

```yaml
networks:
  default:
    name: mfg-demo_default
  traefik:
    external: true
    name: ${TRAEFIK_NETWORK:-traefik_default}
  mariadb:
    external: true
    name: ${MARIADB_NETWORK:-mariadb_default}
```

### 3.2 Traefik 리버스 프록시 및 도메인 바인딩
- 도메인: `mfg-demo.devfor.link`
- HTTPS 엔드포인트(`websecure`, `web` 자동 리다이렉트)
- Let's Encrypt ACME 인증서 자동 발급
- Docker provider 라벨을 통해 동적 라우팅 등록:

```yaml
labels:
  - "traefik.enable=true"
  - "traefik.docker.allownonrunning=true"
  - "traefik.docker.network=${TRAEFIK_NETWORK:-traefik_default}"
  - "traefik.http.routers.mfg-demo.rule=Host(`${TRAEFIK_HOST:-mfg-demo.devfor.link}`)"
  - "traefik.http.routers.mfg-demo.entrypoints=${TRAEFIK_ENTRYPOINTS:-web,websecure}"
  - "traefik.http.routers.mfg-demo.tls=true"
  - "traefik.http.routers.mfg-demo.tls.certresolver=${TRAEFIK_CERTRESOLVER:-letsencrypt}"
  - "traefik.http.routers.mfg-demo.middlewares=sablier-mfg-demo@file"
  - "traefik.http.routers.mfg-demo.service=mfg-demo"
  - "traefik.http.services.mfg-demo.loadbalancer.server.port=80"
```

### 3.3 Sablier Scale-to-Zero 자동 절전
- 미접속 유휴 상태 유지 시 리소스 절약을 위해 컨테이너를 중지합니다.
- 트래픽 인입 시 로딩 인터페이스(`wakeup-ko`)를 표시하며 컨테이너를 1~2초 내에 자동 기동합니다.
- Traefik dynamic configuration(`conf/traefik/dynamic.yml`) 설정:

```yaml
    sablier-mfg-demo:
      plugin:
        sablier:
          sablierUrl: http://sablier:10000
          group: mfg-demo
          sessionDuration: 1h
          ignoreUserAgent:
            - "(?i)uptime-kuma"
          dynamic:
            theme: wakeup-ko
            displayName: mfg-demo.devfor.link
```

- 컨테이너 라벨 및 재시작 방지 정책:
```yaml
restart: "no"
labels:
  - "sablier.enable=true"
  - "sablier.group=mfg-demo"
```

### 3.4 Portainer 환경변수 주입 (No `.env` File Dependency)
- 배포 시 호스트 파일 시스템의 `.env` 파일을 찾지 않고, Portainer Stack UI의 **Environment variables** 탭에서 변수를 직접 주입합니다.
- `env_file:` 지시자를 제거하고 모든 환경변수를 `${VARIABLE_NAME}` 형태로 Compose 파일에 명시했습니다.
- HTTPS 프록시 헤더 및 URL 인식을 위한 `WORDPRESS_CONFIG_EXTRA` 설정:
```yaml
WORDPRESS_CONFIG_EXTRA: |
  if (isset($$_SERVER['HTTP_X_FORWARDED_PROTO']) && strpos($$_SERVER['HTTP_X_FORWARDED_PROTO'], 'https') !== false) {
      $$_SERVER['HTTPS'] = 'on';
  }
  define('WP_HOME', getenv('WP_URL') ?: 'https://${TRAEFIK_HOST:-mfg-demo.devfor.link}');
  define('WP_SITEURL', getenv('WP_URL') ?: 'https://${TRAEFIK_HOST:-mfg-demo.devfor.link}');
  define('FS_METHOD', 'direct');
```

---

## 4. Portainer 환경변수 등록 가이드

Portainer에서 Stack 생성 시 아래 변수들을 등록합니다:

| 환경변수명 | 기본값 / 예시 | 설명 |
|---|---|---|
| `WP_DB_HOST` | `mariadb` | 공통 MariaDB 호스트명 |
| `DB_PORT` | `3306` | 공통 MariaDB 포트 |
| `DB_NAME` | `mfg_demo` | 데이터베이스 이름 |
| `DB_USER` | `mfg_demo` | 데이터베이스 계정 |
| `DB_PASSWORD` | *(시크릿 패스워드)* | 데이터베이스 비밀번호 |
| `WP_TABLE_PREFIX` | `wp_` | 워드프레스 테이블 프리픽스 |
| `WP_DEBUG` | `0` | 디버그 모드 비활성화 |
| `WP_URL` | `https://mfg-demo.devfor.link` | 서비스 퍼블릭 URL |
| `TRAEFIK_HOST` | `mfg-demo.devfor.link` | Traefik 호스트 라우팅 규칙 |
| `TRAEFIK_NETWORK` | `traefik_default` | Traefik 외부 네트워크명 |
| `MARIADB_NETWORK` | `mariadb_default` | MariaDB 외부 네트워크명 |

---

## 5. Cloudflare Tunnel 및 CD 파이프라인

외부 노출은 Cloudflare Tunnel(`mfg-demo.devfor.link` → `https://localhost:443` → Traefik)을 통해 이루어지며,
`git push origin vX.Y.Z` 태그 push가 Forgejo webhook → Portainer stack webhook을 통해 자동 재배포를 트리거합니다.
상세는 [06-deploy-cloudflared-cd.md](./06-deploy-cloudflared-cd.md) 참조.
