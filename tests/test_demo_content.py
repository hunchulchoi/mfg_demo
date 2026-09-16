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
        """하이브리드 자석 보일러와 BLDC 모터 핵심 모델이 포함되어야 함"""
        self.assertIn("HMB-100S", self.html_text)
        self.assertIn("HMB-300I", self.html_text)
        self.assertIn("HMD-3700", self.html_text)
        self.assertIn("100,000 kcal/h", self.html_text)

if __name__ == "__main__":
    unittest.main()
