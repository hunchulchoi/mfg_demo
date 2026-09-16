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

if __name__ == "__main__":
    unittest.main()
