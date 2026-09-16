import re
import unittest
from pathlib import Path

class TestDemoContent(unittest.TestCase):
    def setUp(self):
        self.doc_path = Path(__file__).resolve().parent.parent / "docs" / "03-demo-content-and-seed-data.md"
        self.html_path = Path(__file__).resolve().parent.parent / "docs" / "demo-preview.html"
        self.assertTrue(self.doc_path.exists(), "Seed data doc must exist")
        self.assertTrue(self.html_path.exists(), "Interactive preview HTML must exist")
        self.doc_text = self.doc_path.read_text(encoding="utf-8")
        self.html_text = self.html_path.read_text(encoding="utf-8")

    def test_trust_indicators(self):
        """현대엔지니어링 1차 협력사 및 필수 인증이 포함되어야 함"""
        for text in [self.doc_text, self.html_text]:
            self.assertIn("현대엔지니어링 1차 협력사", text)
            self.assertIn("뿌리기업", text)
            self.assertIn("ISO 9001", text)

    def test_patents_count(self):
        """특허 7건이 문서에 모두 등록 번호와 함께 정의되어 있어야 함"""
        patent_matches = re.findall(r"10-2\d{6}", self.doc_text)
        self.assertGreaterEqual(len(patent_matches), 7, f"Expected 7 patents, found {len(patent_matches)}")

    def test_required_menus_in_html(self):
        """공고 필수 4대 메뉴가 HTML에 명시되어 있어야 함"""
        required_keywords = ["회사소개", "보유기술", "제품 카탈로그", "견적"]
        for kw in required_keywords:
            self.assertIn(kw, self.html_text)

    def test_key_products_included(self):
        """하이브리드 자석 보일러와 BLDC 모터, OEM 6종 모델이 포함되어야 함"""
        for prod in ["HMB-100S", "HMB-300I", "HMB-500X", "HMD-750", "HMD-3700", "HMO-STEEL"]:
            self.assertIn(prod, self.html_text)
        self.assertIn("100,000 kcal/h", self.html_text)
        self.assertIn("id=\"oem\"", self.html_text)

    def test_patents_in_html(self):
        """HTML 프리뷰에도 특허 7건 등록번호가 모두 노출되어야 함"""
        for pat in ["10-2412891", "10-2384912", "10-2519302", "10-2294819", "10-2184920", "10-2601934", "10-2648192"]:
            self.assertIn(pat, self.html_text)

    def test_demo_notice_banner_in_html(self):
        """최상단에 데모용 페이지 및 가상 데이터 안내 배너가 있어야 함"""
        self.assertIn("데모용 페이지", self.html_text)
        self.assertIn("가상의 데이터", self.html_text)

    def test_light_theme_applied(self):
        """라이트 테마의 기본 바디 클래스(bg-slate-50 text-slate-800 등)가 적용되어야 함"""
        self.assertIn("bg-slate-50", self.html_text)
        self.assertNotIn("bg-slate-950 text-slate-100", self.html_text)

    def test_product_images_included(self):
        """생동감 있는 제품 및 공장 실사 이미지가 포함되어야 함"""
        self.assertIn("images/hybrid_boiler_hero.jpg", self.html_text)
        self.assertIn("images/bldc_motor_product.jpg", self.html_text)
        self.assertIn("images/heavy_steel_oem.jpg", self.html_text)

    def test_hero_background_image_included(self):
        """히어로 섹션 배경에 공장 및 연구소 실사 배경 이미지가 적용되어야 함"""
        self.assertIn("images/hero_factory_lab_bg.jpg", self.html_text)

    def test_supanova_redesign_standards(self):
        """Supanova Redesign 엔진 표준 (Pretendard 폰트, keep-all 줄바꿈, 마키 롤링 등) 준수 여부"""
        self.assertIn("Pretendard", self.html_text)
        self.assertIn("keep-all", self.html_text)
        self.assertIn("marquee", self.html_text)

    def test_semantic_html_and_accessibility(self):
        """시맨틱 마크업 (<main>, h2 계층), marquee aria-hidden, prefers-reduced-motion 지원"""
        self.assertIn("<main", self.html_text)
        self.assertIn("</main>", self.html_text)
        self.assertIn("<h2", self.html_text)
        # 5대 핵심 섹션 h2 계층 보장
        self.assertIn("<h2", self.html_text.split('id="company"')[1].split('</section>')[0])
        self.assertIn("<h2", self.html_text.split('id="technology"')[1].split('</section>')[0])
        self.assertIn("<h2", self.html_text.split('id="products"')[1].split('</section>')[0])
        self.assertIn("<h2", self.html_text.split('id="oem"')[1].split('</section>')[0])
        self.assertIn("<h2", self.html_text.split('id="contact"')[1].split('</section>')[0])
        self.assertIn('aria-hidden="true"', self.html_text)
        self.assertIn("prefers-reduced-motion", self.html_text)
        self.assertIn("mask-linear", self.html_text)

    def test_form_elements_and_file_upload(self):
        """견적 폼에 name, id, label for 바인딩 및 실제 file input 존재 여부"""
        self.assertIn('<input type="file"', self.html_text)
        self.assertIn('name="company"', self.html_text)
        self.assertIn('name="contact_person"', self.html_text)
        self.assertIn('name="phone"', self.html_text)
        self.assertIn('id="file_attachment"', self.html_text)
        self.assertIn('for="company_name"', self.html_text)
        self.assertIn('for="contact_person"', self.html_text)
        self.assertIn('for="contact_phone"', self.html_text)
        self.assertIn('for="file_attachment"', self.html_text)

    def test_bento_grid_and_mobile_nav(self):
        """Bento Grid 비대칭 컬럼, 모바일 1열 반응형 지표 및 모바일 햄버거 메뉴 지원"""
        self.assertIn("lg:col-span-7", self.html_text)
        self.assertIn("lg:col-span-5", self.html_text)
        self.assertIn("grid-cols-1 sm:grid-cols-3", self.html_text)
        self.assertIn("mobile-menu-btn", self.html_text)
        self.assertIn("mobile-menu", self.html_text)

    def test_catalog_pdf_one_click_buttons(self):
        """카탈로그 주요 제품군에 1-클릭 PDF 사양서 다운로드 버튼 제공 및 'PDF는 준비 중입니다' 알림 검증"""
        self.assertIn('PDF 카탈로그', self.html_text)
        self.assertIn('HMB-300I 제품 카탈로그 PDF 다운로드', self.html_text)
        self.assertIn('HMB-100S 제품 카탈로그 PDF 다운로드', self.html_text)
        self.assertIn('HMB-500X 제품 사양서 PDF 다운로드', self.html_text)
        self.assertIn('BLDC 모터 카탈로그 PDF 다운로드', self.html_text)
        self.assertIn('철구조물 가공 사양서 PDF 다운로드', self.html_text)
        self.assertIn("PDF는 준비 중입니다.", self.html_text)

    def test_hero_35_percent_background(self):
        """히어로 배경의 공장·연구소 실사 이미지가 35% 농도(opacity-[0.35])로 균형감 있게 적용되어야 함"""
        self.assertIn("images/hero_factory_lab_bg.jpg", self.html_text)
        self.assertIn("opacity-[0.35]", self.html_text)

    def test_scroll_reveal_title_interaction_across_all_sections(self):
        """스크롤 시 섹션 제목 인터랙션 효과(scroll-reveal-title)가 5대 핵심 섹션 모두에 적용되고 견고한 옵저버가 동작해야 함"""
        # 5대 핵심 섹션 모두 scroll-reveal-title 클래스 포함 확인
        self.assertIn("scroll-reveal-title", self.html_text.split('id="company"')[1].split('</section>')[0])
        self.assertIn("scroll-reveal-title", self.html_text.split('id="technology"')[1].split('</section>')[0])
        self.assertIn("scroll-reveal-title", self.html_text.split('id="products"')[1].split('</section>')[0])
        self.assertIn("scroll-reveal-title", self.html_text.split('id="oem"')[1].split('</section>')[0])
        self.assertIn("scroll-reveal-title", self.html_text.split('id="contact"')[1].split('</section>')[0])

        # IntersectionObserver 및 안전 fallback, 초기 뷰포트 체크 로직 확인
        self.assertIn("IntersectionObserver", self.html_text)
        self.assertIn("initScrollReveal", self.html_text)
        self.assertIn("getBoundingClientRect", self.html_text)
        self.assertIn("title-accent-bar", self.html_text)
        self.assertIn(".scroll-reveal-title.revealed", self.html_text)

    def test_dummy_phone_numbers_all_zeros(self):
        """가상 데모용 전화번호가 0000 형식으로 안전하게 처리되어야 함"""
        # 헤더 상단 및 푸터의 대표 전화번호가 031-0000-0000 / FAX 031-0000-0000 이어야 함
        self.assertIn("031-0000-0000", self.html_text)
        self.assertIn("TEL: 031-0000-0000", self.html_text)
        self.assertIn("FAX: 031-0000-0000", self.html_text)
        # 견적 폼 placeholder 전화번호도 010-0000-0000 이어야 함
        self.assertIn('placeholder="010-0000-0000"', self.html_text)
        # 기존 특정 번호들은 모두 제거되어야 함
        self.assertNotIn("031-355-9400", self.html_text)
        self.assertNotIn("031-355-9409", self.html_text)
        self.assertNotIn("010-3841-5928", self.html_text)

        # 문서(03-demo-content-and-seed-data.md) 내 전화번호도 0000 표준화 검증
        self.assertIn("031-0000-0000", self.doc_text)
        self.assertIn("010-0000-0000", self.doc_text)
        self.assertNotIn("010-3841-XXXX", self.doc_text)
        self.assertNotIn("010-9921-XXXX", self.doc_text)
        self.assertNotIn("010-5201-XXXX", self.doc_text)

if __name__ == "__main__":
    unittest.main()







