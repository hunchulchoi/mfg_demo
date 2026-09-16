# [기술 스택 & 솔루션] 워드프레스 테마 및 플러그인 선정 가이드

## 1. 개요 및 선정 원칙

* **대상 프로젝트**: 위시켓 158398 제조 기업 홈페이지 구축 (하이브리드 자석 보일러, BLDC 모터, 철구조물 OEM)
* **제약 조건**: 
  * 공급가액 300만 원 이하, 제작 기간 1개월
  * 소스코드 원본 납품 요구 조건 충족 (클라우드 빌더형 대신 자체 호스팅 워드프레스)
  * 고객사가 납품 후 직접 제품 스펙 수정 및 카탈로그 업로드가 가능해야 함
* **선정 원칙**:
  1. **올드한 다목적 테마 배제**: Avada, BeTheme, Enfold 등 2010년대식 무거운 레거시 테마 지양 (속도 저하, 낡은 디자인, 종속성 문제).
  2. **코어 웹 바이탈(Core Web Vitals) 극대화**: 초경량 CSS/JS, 90점 이상의 모바일 속도 보장.
  3. **B2B 리드 전환 특화**: 인터랙티브 스펙 비교, 단계별 견적 폼, 1클릭 PDF 다운로드 지원.

---

## 2. 추천 테마(Theme) 및 빌더 조합 비교

### 🥇 조합 1 (강력 추천): Kadence WP + Kadence Blocks (모던 블록 기반)
* **구성**: **Kadence Theme (무료/Pro) + Kadence Blocks** (WordPress 코어 구텐베르크 기반)
* **특징**:
  * 외부 페이지 빌더 없이 워드프레스 순수 블록 에디터 위에서 구동되어 로딩 속도가 압도적임.
  * 글로벌 B2B 테크 사이트 특유의 깔끔한 그리드 레이아웃, 모던 산세리프 타이포그래피, 반응형 헤더/푸터 지원.
  * 연간 라이선스 만료 후에도 레이아웃이 깨지지 않고 소스코드 형태 그대로 유지/수정 가능 (납품 리스크 최소화).
* **적합 이유**: 300만 원 이하 예산에서 가장 유지보수가 안정적이고 소스코드 납품 시 군더더기 없는 최상의 조합.

### 🥈 조합 2 (디자인 완성도 & 속도 최우선): Hello Elementor + Elementor Pro
* **구성**: **Hello Elementor (초경량 베이스 테마) + Elementor Pro**
* **특징**:
  * 전 세계 1위 빌더로, B2B 인더스트리얼/엔지니어링 템플릿 킷(Envato Elements)과 결합 시 1~2주 내에 고품질 모던 UI 구현 가능.
  * 3D 제품 쇼케이스, 스크롤 애니메이션, 탭형 특허 갤러리를 코딩 없이 직관적으로 배치.
* **유의 사항**: 소스코드 납품 후 고객사가 Elementor를 다루지 못하면 혼란스러울 수 있으므로 기본 페이지 편집 가이드 매뉴얼 제공 필요.

### 🥉 조합 3 (엔지니어링 미니멀리즘): GeneratePress + GenerateBlocks
* **구성**: **GeneratePress Premium + GenerateBlocks**
* **특징**:
  * 코드가 가장 정결하고 가벼운 테마 중 하나. 
  * 군더더기 없는 기술 사양 중심의 웹사이트에 최적.

---

## 3. 기능별 필수 플러그인 추천 구성표

| 기능 분류 | 추천 플러그인 | 대안 플러그인 | 선정 사유 및 구현 기능 |
| :--- | :--- | :--- | :--- |
| **B2B 견적 문의<br>(Lead Gen)** | **Fluent Forms** | WPForms Pro | • 단계별 안내형(Multi-step) 폼 기본 지원<br>• 도면/CAD 파일 업로드 지원<br>• 고객/담당자 자동 알림 이메일<br>• 접수 시 카카오 알림톡/텔레그램 연동 용이 |
| **제품/스펙 관리<br>(CPT & Custom Field)** | **ACF (Advanced Custom Fields)** | Pods | • 보일러/모터 제품별 스펙(열량, 전력, 규격, 카탈로그 PDF 링크)을 관리자 화면에서 폼 형태로 손쉽게 입력·수정할 수 있도록 구조화 |
| **SEO & 검색 최적화** | **Rank Math SEO** | Yoast SEO | • 가볍고 빠름, 네이버/구글 색인 최적화<br>• B2B 제조사 및 제품(Product) Schema 마크업 지원 |
| **속도 & 캐싱** | **LiteSpeed Cache** (서버 지원 시)<br>or **WP Rocket / WP Super Cache** | FlyingPress | • 이미지 WebP 자동 변환, CSS/JS 지연 로딩<br>• 모바일 페이지 속도 90점+ 달성 |
| **보안 (Security)** | **Solid Security** (구 iThemes) | Wordfence | • 관리자 로그인 URL 변경, 브루트포스 차단<br>• 파일 변조 감지 및 보안 헤더 설정 |
| **백업 & 이관** | **UpdraftPlus** | All-in-One WP Migration | • 정기 자동 백업 (Google Drive / S3 연동)<br>• 고객사 납품 시 사이트 전체 파일/DB 백업본 전달용 |
| **다국어 (선택 사항)** | **Polylang** | WPML | • 향후 해외 바이어 대상 영문 카탈로그 확장 시 가볍게 다국어 지원 |

---

## 4. 본 제조사(보일러·모터·철구조물) 전용 구현 아키텍처

```
[WordPress Core (최신 6.x)]
   ├── [Theme]: Kadence or Hello Elementor (No-jQuery, Modern CSS Grid)
   ├── [Data Model - ACF]:
   │     ├── 제품 카탈로그 (Custom Post Type: Products)
   │     │     ├── 필드: 모델명, 정격용량(kcal/h), 소비전력(kW), 정격전압, 제품특징
   │     │     └── 애셋: 고화질 투시도 이미지, PDF 카탈로그 파일, 3D CAD 파일
   │     └── 특허 및 인증 (Custom Post Type: Patents)
   │           └── 필드: 특허명, 등록번호, 인증기관, 인증서 원본 이미지 모달
   └── [Conversion - Fluent Forms]:
         └── 3단계 견적 문의 폼 (제품선택 -> 환경/용량 -> 도면첨부 & 연락처)
```

---

## 5. 실무 권장 실행 방안 (납품 및 검수 대비)

1. **템플릿 킷(Template Kit) 기반 착수**:
   * Envato Elements 등에서 *Clean Energy, Industrial Machinery, Engineering Tech* 최신 템플릿 킷을 선정하여 기본 와이어프레임 및 디자인 톤앤매너 구축.
2. **고객사 관리 편의성 (ACF 기반 관리자 UI)**:
   * 고객사가 복잡한 페이지 빌더를 직접 건드리지 않고, 워드프레스 관리자 메뉴의 `[제품 관리]`와 `[특허/인증 관리]`에서 텍스트와 파일만 올리면 자동으로 모던 카드 UI에 반영되도록 CPT(Custom Post Type) 템플릿 세팅.
3. **소스코드 원본 납품 패키징**:
   * 최종 검수 시 `UpdraftPlus` 풀 백업 아카이브 + 테마/차일드테마 소스 + DB 덤프를 제공하여 위시켓 공고의 "소스코드 원본 납품" 요건을 완벽히 충족.
