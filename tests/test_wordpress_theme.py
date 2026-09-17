import re
import unittest
from pathlib import Path

THEME = Path(__file__).resolve().parent.parent / "wordpress" / "wp-content" / "themes" / "hanmac-tech"


class TestWordPressTheme(unittest.TestCase):
    def setUp(self):
        self.theme = THEME
        self.assertTrue(self.theme.is_dir(), "Theme directory must exist")

    def _read(self, rel):
        path = self.theme / rel
        self.assertTrue(path.exists(), f"{rel} must exist")
        return path.read_text(encoding="utf-8")

    def test_child_theme_header(self):
        """Kadence 차일드 테마 헤더 선언"""
        style = self._read("style.css")
        self.assertIn("Theme Name:", style)
        self.assertRegex(style, r"Template:\s*kadence")

    def test_required_files(self):
        """워드프레스 테마 필수 파일 존재"""
        for f in ["style.css", "functions.php", "index.php", "front-page.php",
                  "header.php", "footer.php"]:
            self.assertTrue((self.theme / f).exists(), f"{f} missing")

    def test_functions_enqueues_assets(self):
        """functions.php가 Tailwind CDN, Pretendard, Font Awesome, main.js를 enqueue"""
        fn = self._read("functions.php")
        self.assertIn("wp_enqueue_script", fn)
        self.assertIn("cdn.tailwindcss.com", fn)
        self.assertIn("Pretendard", fn)
        self.assertIn("font-awesome", fn)
        self.assertIn("main.js", fn)
        self.assertIn("wp_head", self._read("header.php"))
        hdr = self._read("header.php")
        self.assertIn('rel="icon"', hdr)
        self.assertTrue((self.theme / "assets" / "images" / "favicon.svg").exists())
        self.assertIn("wp_footer", self._read("footer.php"))

    def test_cpt_registration(self):
        """제품·특허·견적문의 CPT 등록"""
        cpt = self._read("inc/cpt.php")
        self.assertIn("register_post_type", cpt)
        self.assertIn("hmt_product", cpt)
        self.assertIn("hmt_patent", cpt)
        self.assertIn("hmt_inquiry", cpt)
        # 관리자 메타박스 기반 커스텀필드
        self.assertIn("add_meta_box", cpt)
        self.assertIn("register_post_meta", cpt)

    def test_seed_data_products(self):
        """시드 데이터에 6개 제품 모델 포함"""
        seed = self._read("inc/seed.php")
        for prod in ["HMB-100S", "HMB-300I", "HMB-500X", "HMD-750", "HMD-3700", "HMO-STEEL"]:
            self.assertIn(prod, seed)
        self.assertIn("after_switch_theme", seed)
        self.assertIn("wp_insert_post", seed)

    def test_seed_data_patents(self):
        """시드 데이터에 특허 7건 등록번호 포함"""
        seed = self._read("inc/seed.php")
        for pat in ["10-2412891", "10-2384912", "10-2519302", "10-2294819",
                    "10-2184920", "10-2601934", "10-2648192"]:
            self.assertIn(pat, seed)

    def test_template_parts_exist(self):
        """5대 핵심 섹션 템플릿 파트 존재 및 앵커 ID"""
        for part, anchor in [
            ("hero", "hero"), ("pillars", "company"), ("technology", "technology"),
            ("products", "products"), ("oem", "oem"), ("contact", "contact"),
        ]:
            tpl = self._read(f"template-parts/{part}.php")
            self.assertIn(f'id="{anchor}"' if anchor != "hero" else "<section", tpl)

    def test_front_page_structure(self):
        """front-page.php가 템플릿 파트를 순서대로 로드"""
        fp = self._read("front-page.php")
        self.assertIn("get_header", fp)
        self.assertIn("get_footer", fp)
        self.assertIn("get_template_part", fp)
        for part in ["hero", "pillars", "technology", "products", "oem", "contact"]:
            self.assertIn(part, fp)

    def test_products_rendered_from_cpt(self):
        """제품 섹션이 WP_Query 루프로 CPT 데이터 렌더링"""
        tpl = self._read("template-parts/products.php")
        self.assertIn("hmt_product", tpl)
        self.assertIn("WP_Query", tpl)
        self.assertIn("get_post_meta", tpl)

    def test_patents_rendered_from_cpt(self):
        """특허 섹션이 hmt_patent CPT 루프로 렌더링"""
        tpl = self._read("template-parts/technology.php")
        self.assertIn("hmt_patent", tpl)
        self.assertIn("WP_Query", tpl)

    def test_quote_form_handler(self):
        """견적 폼 admin-post 핸들러: nonce 검증, inquiry 저장, 리다이렉트"""
        fh = self._read("inc/form-handler.php")
        self.assertIn("admin_post", fh)
        self.assertIn("wp_verify_nonce", fh)
        self.assertIn("hmt_inquiry", fh)
        self.assertIn("wp_safe_redirect", fh)
        contact = self._read("template-parts/contact.php")
        self.assertIn("admin-post.php", contact)
        self.assertIn("wp_nonce_field", contact)
        self.assertIn('value="hmt_quote"', contact)
        self.assertIn('name="product_type"', contact)
        self.assertIn('name="company"', contact)
        self.assertIn('name="contact_person"', contact)
        self.assertIn('name="phone"', contact)
        self.assertIn('type="file"', contact)

    def test_demo_content_parity(self):
        """데모 핵심 콘텐츠가 템플릿에 유지됨"""
        all_tpl = "".join(
            p.read_text(encoding="utf-8") for p in (self.theme / "template-parts").glob("*.php")
        ) + self._read("header.php") + self._read("footer.php") + self._read("inc/i18n.php")
        for kw in ["현대엔지니어링 1차 협력사", "뿌리기업", "ISO 9001",
                   "031-0000-0000", "데모용 페이지", "가상의 데이터",
                   "scroll-reveal-title", "title-accent-bar", "marquee"]:
            self.assertIn(kw, all_tpl, f"{kw} missing in theme templates")

    def test_js_interactions(self):
        """모바일 메뉴, scroll-reveal 옵저버 JS 자산 존재"""
        js = self._read("assets/js/main.js")
        self.assertIn("mobile-menu-btn", js)
        self.assertIn("IntersectionObserver", js)
        self.assertIn("scroll-reveal-title", js)

    def test_i18n_support(self):
        """i18n: inc/i18n.php, hmt_t 딕셔너리 4개국어, 언어 스위처, 함수 로드"""
        i18n = self._read("inc/i18n.php")
        fn = self._read("functions.php")
        self.assertIn("inc/i18n.php", fn)
        self.assertIn("function hmt_t", i18n)
        self.assertIn("function hmt_lang", i18n)
        for lang in ["'ko'", "'en'", "'zh'", "'ja'"]:
            self.assertIn(lang, i18n)
        for key in ["nav_company", "hero_title_2", "contact_title", "cert_headline"]:
            self.assertIn(key, i18n)
        hdr = self._read("header.php")
        self.assertIn("hmt_lang_url", hdr)
        self.assertIn("日本語", hdr)
        # 언어 스위처 국기 이모지
        for flag in ["\U0001f1f0\U0001f1f7", "\U0001f1fa\U0001f1f8", "\U0001f1e8\U0001f1f3", "\U0001f1ef\U0001f1f5"]:
            self.assertIn(flag, hdr)
        # word-break: keep-all은 한국어 전용 — CJK(일/중)는 문자 단위 줄바꿈 필요
        css = self._read("assets/css/theme.css")
        self.assertIn('html[lang^="ko"]', css)
        import re
        self.assertIsNone(re.search(r"^body\s*\{[^}]*word-break:\s*keep-all", css, re.M))
        # 템플릿에 hmt_t 사용
        tpl = "".join(p.read_text() for p in (self.theme / "template-parts").glob("*.php"))
        self.assertGreater(tpl.count("hmt_t("), 50)

    def test_gnb_breakpoint_lg(self):
        """중간 화면(768~1024px)에서 GNB 깨짐 방지 — 데스크톱 내비는 lg부터"""
        hdr = self._read("header.php")
        self.assertIn("hidden lg:flex", hdr)
        self.assertIn("lg:hidden", hdr)
        self.assertNotIn("hidden md:flex items-center space-x-8", hdr)

    def test_helpers_file_no_template_functions(self):
        """헬퍼 함수는 inc/helpers.php에만 — 템플릿 파트 내 function 정의 금지 (이중 로드 방지)"""
        helpers = self._read("inc/helpers.php")
        self.assertIn("hmt_spec_pairs", helpers)
        self.assertIn("hmt_product_image", helpers)
        self.assertIn("hmt_accent_classes", helpers)
        for tpl in (self.theme / "template-parts").glob("*.php"):
            self.assertNotIn("function hmt_", tpl.read_text(encoding="utf-8"), tpl.name)

    def test_pdf_catalog_url_field(self):
        """공고「카탈로그 업로드」요건: 제품별 PDF URL 메타 + 프론트 링크 렌더링"""
        cpt = self._read("inc/cpt.php")
        self.assertIn("pdf_url", cpt)
        tpl = self._read("template-parts/products.php")
        self.assertIn("hmt_pdf_url", tpl)
        self.assertIn('target="_blank"', tpl)

    def test_form_security_hardening(self):
        """견적 폼: 30MB 서버 강제, IP 레이트리밋, 첨부는 attachment로 저장"""
        fh = self._read("inc/form-handler.php")
        self.assertIn("HMT_MAX_UPLOAD_BYTES", fh)
        self.assertIn("get_transient", fh)
        self.assertIn("media_handle_upload", fh)
        self.assertIn("upload_mimes", fh)
        self.assertIn("! $post_id || is_wp_error( $post_id )", fh)

    def test_save_meta_capability_and_whitelist(self):
        """메타 저장 시 capability 검사 + layout/accent 화이트리스트"""
        cpt = self._read("inc/cpt.php")
        self.assertIn("current_user_can", cpt)
        self.assertIn("in_array", cpt)
        self.assertIn("'text'", cpt)

    def test_flagship_badge_parity(self):
        """Flagship 카드: 리본(Best Seller)과 칩(공장 공정·플랜트 표준) 이중 배지 패리티"""
        seed = self._read("inc/seed.php")
        self.assertIn("Best Seller", seed)
        self.assertIn("공장 공정·플랜트 표준", seed)
        tpl = self._read("template-parts/products.php")
        self.assertIn("hmt_ribbon", tpl)
        self.assertIn("hmt_badge_tone", tpl)
        self.assertIn("'text' === $layout", tpl)

    def test_cert_popup_layer(self):
        """NeT/NeP 인증 레이어 팝업: 템플릿 파트, front-page 포함, 닫기/오늘하루보지않기 JS"""
        tpl = self._read("template-parts/cert-popup.php") + self._read("inc/i18n.php")
        self.assertIn("cert-popup", tpl)
        self.assertIn("NeT", tpl)
        self.assertIn("NeP", tpl)
        self.assertIn("신기술지정", tpl)
        self.assertIn("신제품지정", tpl)
        self.assertIn("하이브리드자석보일러", (tpl + self._read("inc/i18n.php")).replace(" ", ""))
        self.assertIn("cert_popup_close", tpl)
        self.assertIn("오늘 하루 보지 않기", tpl)
        fp = self._read("front-page.php")
        self.assertIn("cert-popup", fp)
        js = self._read("assets/js/main.js")
        self.assertIn("cert-popup", js)
        self.assertIn("localStorage", js)
        for img in ["net_cert_badge.png", "nep_cert_badge.png"]:
            self.assertTrue((self.theme / "assets" / "images" / img).exists(), img)

    def test_cert_popup_has_certificate_gold_decoration(self):
        """상장 스타일 데코: 금박 씰 + 골드 프레임"""
        tpl = self._read("template-parts/cert-popup.php")
        css = self._read("assets/css/theme.css")
        self.assertIn("gold-seal", tpl)
        self.assertIn("cert-frame", tpl)
        self.assertIn("seal-ribbon", tpl)
        self.assertIn("cert-headline", tpl)
        self.assertIn(".gold-seal", css)
        self.assertIn(".cert-frame", css)
        self.assertIn(".seal-ribbon", css)
        self.assertIn(".cert-headline", css)

    def test_images_copied(self):
        """테마 assets/images에 데모 이미지 4종 복사"""
        for img in ["hero_factory_lab_bg.jpg", "hybrid_boiler_hero.jpg",
                    "bldc_motor_product.jpg", "heavy_steel_oem.jpg"]:
            self.assertTrue((self.theme / "assets" / "images" / img).exists(), img)


if __name__ == "__main__":
    unittest.main()
