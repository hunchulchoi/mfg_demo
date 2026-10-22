# [구현] demo-preview.html → 워드프레스 변환 (Kadence 차일드 테마)

## 1. 개요

* **소스**: `docs/demo-preview.html` (895라인 단일 HTML 데모 프리뷰)
* **산출물**: `wordpress/wp-content/themes/hanmac-tech/` — Kadence WP 차일드 테마
* **선정 근거**: `02-tech-stack-wordpress.md` 조합 1 (Kadence + 블록 기반, 소스코드 납품 용이)
* **요구 반영**: 공고의 "소스코드 원본 납품" 및 "고객사 직접 제품 스펙 수정" 조건 → CPT + 네이티브 메타박스로 구현 (ACF 없이도 동작)

## 2. 테마 구조

```
wordpress/wp-content/themes/hanmac-tech/
├── style.css                  # 차일드 테마 헤더 (Template: kadence)
├── functions.php              # 자산 enqueue (Tailwind CDN, Pretendard, FA, main.js)
├── index.php                  # 폴백 템플릿
├── front-page.php             # 랜딩 6섹션 조합
├── header.php                 # 데모 배너 + 인증 마키 + GNB + 모바일 드로어
├── footer.php                 # 회사 정보 푸터
├── inc/
│   ├── helpers.php            # 스펙 파서/이미지 폴백/accent·badge 컬러 맵
│   ├── cpt.php                # hmt_product / hmt_patent / hmt_inquiry CPT + 메타박스
│   ├── seed.php               # 테마 활성화 시 데모 시드 (제품 5, 특허 7, 전면 페이지 설정)
│   └── form-handler.php       # admin-post 견적 폼 처리 (nonce → CPT 저장 → 메일 → 리다이렉트)
├── template-parts/
│   ├── hero.php               # 히어로 (35% 배경 이미지, 지표 카드)
│   ├── pillars.php            # 2대 핵심축 (#company)
│   ├── technology.php         # 특허 3스텝 + CPT 루프 테이블 (#technology)
│   ├── products.php           # 제품 벤토 그리드 CPT 루프 (#products)
│   ├── oem.php                # 철구조물 OEM (#oem)
│   └── contact.php            # 견적 폼 → admin-post.php (#contact)
└── assets/
    ├── css/theme.css          # scroll-reveal, marquee, accent-bar (demo-preview 이관)
    ├── js/main.js             # 모바일 메뉴, IntersectionObserver, 파일 업로드 라벨
    └── images/                # 데모 실사 이미지 4종
```

## 3. 데이터 모델 (관리자 편집 가능)

| CPT | 관리자 메뉴 | 메타 필드 |
| :--- | :--- | :--- |
| `hmt_product` | 제품 관리 | model, tagline, badge, badge_tone(sky/teal/emerald/amber), ribbon(flagship 우상단 리본), cta_label, pdf_label, pdf_url(카탈로그 링크), layout(flagship/secondary/card/text), accent(sky/teal/amber), spec_lines(`라벨\|값` 줄 단위) |
| `hmt_patent` | 특허/인증 관리 | reg_no(등록번호), applied_models(적용 모델) |
| `hmt_inquiry` | 견적 문의 | product_type, environment, capacity, company, contact_person, phone, message, file |

* 제품 카드 레이아웃은 `hmt_layout` 메타로 벤토 그리드 내 위치/형태 결정 (flagship 7열 / secondary 5열 / card 4열 이미지 / text 4열 텍스트)
* `hmt_pdf_url`에 미디어 라이브러리 PDF 주소 입력 시 다운로드 링크 활성화, 미입력 시 "PDF는 준비 중입니다" 알림
* 대표이미지(썸네일) → 카드 상단 사진, 미지정 시 accent 컬러별 기본 이미지 폴백
* 견적 폼: `admin_post_hmt_quote` 핸들러 → nonce + IP당 시간 5회 레이트리밋 + 30MB 업로드 제한 → `hmt_inquiry` 비공개 글 저장 → 첨부는 inquiry의 미디어 attachment로 보관 → 관리자 메일 → `#contact` 리다이렉트(성공/실패/레이트리밋 배너)

## 4. 데모 프리뷰와의 패리티

* 섹션 6개(히어로/2축/특허/제품/OEM/견적) + 상단 마키 + 데모 배너 + 푸터 동일 이관
* Tailwind CDN 동일 설정(brand/energy 컬러, tinted shadow, Pretendard) 유지
* scroll-reveal-title IntersectionObserver, 모바일 드로어, 파일 업로드 라벨 JS 이관
* 가상 전화번호 0000 표준화 유지 (031-0000-0000, 010-0000-0000)

## 5. 설치 방법

### 로컬 (docker-compose)

```bash
./scripts/setup-local.sh   # db+wordpress 기동 → core install → kadence → hanmac-tech 활성화(시드 자동)
# http://localhost:8090  /  wp-admin: admin / admin1234!
```

* `docker-compose.yml`: mariadb:11.4 + wordpress:7.1-php8.4-apache (포트 8090) + wp-cli `tools` 프로파일 서비스
* 테마 디렉토리는 `:ro` 바인드 마운트 — 로컬 편집 즉시 반영

### 수동 설치

1. Kadence 테마 설치 (`wp theme install kadence` 또는 관리자 > 테마)
2. `hanmac-tech` 폴더를 `wp-content/themes/`에 복사
3. 테마 활성화 → `after_switch_theme` 훅이 제품 5종·특허 7건 시드 + "메인" 전면 페이지 자동 설정
4. 견적 문의는 관리자 > 견적 문의 메뉴에서 열람

## 6. NeT/NeP 인증 레이어 팝업

* `template-parts/cert-popup.php` — 전면 페이지 로드 시 표시되는 모달 레이어
  * "AI기반 하이브리드 자석보일러" + NeT(신기술지정)/NeP(신제품지정) 카드
  * 상장 스타일 데코: 금박 씰(왼쪽 워터마크) + 진홍 메달 리본 + 이중 금테 프레임 + 대각 코너 장식
* 인증 마크: **공식 도안 사용** — NET `netmark.or.kr`, NEP `nepmark.or.kr` 공식 이미지 (`net_cert_badge.png`, `nep_cert_badge.png`)
* 인증번호 `제2026-1042호`/`제2026-2087호`는 가상 — "데모용 가상 데이터" 고지 포함
* 동작: `localStorage hmt_cert_dismissed` 당일 스킵, "오늘 하루 보지 않기" 체크박스, X/닫기/배경/ESC 닫기, 스크롤 잠금

## 7. 테스트

* `tests/test_wordpress_theme.py` — 테마 헤더/필수파일/enqueue/CPT/시드/템플릿파트/폼핸들러/데모 패리티/JS/이미지 + 리뷰 회귀 + 팝업(레이어/공식 마크/상장 데코/GNB lg 브레이크포인트)
* 전체 45건 통과

## 8. 반응형

* GNB: `lg`(1024px) 이상에서만 데스크톱 내비 노출 — 768~1024px은 햄버거 드로어 (중간 화면 겹침 방지)
* 스크롤 제목 리빌: blur+slide-up+자간 settle + 내부 줄 스태거, `prefers-reduced-motion` 대응

## 9. 다국어 (i18n)

* `inc/i18n.php` — `hmt_t(한글키)` 딕셔너리 방식 (ko/en/zh/ja, 약 120키)
* 언어 결정: `?lang=` → `hmt_lang` 쿠키(30일) → Accept-Language → ko
* 헤더 스위처: 데스크톱 GNB 우측 + 모바일 드로어 하단
* `<html lang>` 자동 변경, 시드 CPT 컨텐츠(제품명/태그라인/스펙라벨/특허명)도 딕셔너리로 번역
* 신규 한글 문자열 추가 시 `hmt_i18n_dict()`에 4개국어 항목 추가 필요

## 10. 한계 및 후속 과제

* Tailwind CDN은 데모용 — 운영 전환 시 사전 컴파일 또는 Kadence 블록 스타일로 대체 권장
* 파일 첨부는 `wp_handle_upload` 로컬 저장 — 운영 시 Fluent Forms 연동 또는 스토리지 분리 검토
* PHP lint 미실행 (로컬 PHP CLI 없음) — 실서버 배포 시 `php -l` 검증 필요
