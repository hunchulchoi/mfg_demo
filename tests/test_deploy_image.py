import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
COMPOSE = ROOT / "docker-compose.yml"
DOCKERFILE = ROOT / "Dockerfile"
THEME_INIT = ROOT / "docker" / "theme-init.sh"
OVERRIDE = ROOT / "docker-compose.override.yml"


class TestDeployImage(unittest.TestCase):
    """Portainer Git 스택은 상대경로 bind mount가 호스트 /data/compose/<id>/ 로
    해석되어 빈 디렉토리가 마운트된다(WSOD 원인). 테마는 이미지에 베이크해야 한다."""

    def setUp(self):
        self.compose = COMPOSE.read_text(encoding="utf-8")

    def test_dockerfile_bakes_child_theme(self):
        """Dockerfile이 hanmac-tech 테마를 /usr/src/wordpress에 베이크"""
        self.assertTrue(DOCKERFILE.exists(), "Dockerfile must exist for Portainer build")
        text = DOCKERFILE.read_text(encoding="utf-8")
        self.assertIn("wordpress/wp-content/themes/hanmac-tech", text)
        self.assertIn("/usr/src/wordpress/wp-content/themes", text)

    def test_dockerfile_bakes_kadence_parent(self):
        """child theme 템플릿인 kadence 부모 테마도 이미지에 포함"""
        self.assertTrue(DOCKERFILE.exists())
        text = DOCKERFILE.read_text(encoding="utf-8")
        self.assertIn("kadence", text.lower())

    def test_theme_init_syncs_into_volume(self):
        """기존 wp_data 볼륨에도 재배포 시 테마가 반영되도록 시작 시 동기화"""
        self.assertTrue(THEME_INIT.exists(), "docker/theme-init.sh must exist")
        text = THEME_INIT.read_text(encoding="utf-8")
        self.assertIn("/var/www/html/wp-content/themes", text)
        self.assertIn("docker-entrypoint.sh", text)

    def test_compose_builds_image(self):
        """wordpress 서비스가 build 지시자를 사용하되 pullable image 이름은 지정하지 않음.
        image 이름을 지정하면 compose pull이 레지스트리를 조회하다 실패해 배포가 중단됨
        (wp-motion과 동일하게 build-only 서비스여야 Portainer 재배포가 동작)"""
        self.assertIn("build:", self.compose)
        self.assertNotIn("mfg-demo-wp", self.compose)

    def test_no_relative_theme_bind_mount(self):
        """배포 compose에 호스트 상대경로 테마 bind mount가 없어야 함"""
        self.assertNotIn("./wordpress/wp-content/themes", self.compose)

    def test_local_override_keeps_live_mount(self):
        """로컬 개발용 override는 테마 bind mount를 유지 (Portainer는 읽지 않음)"""
        self.assertTrue(OVERRIDE.exists(), "docker-compose.override.yml must exist")
        text = OVERRIDE.read_text(encoding="utf-8")
        self.assertIn("./wordpress/wp-content/themes/hanmac-tech", text)


if __name__ == "__main__":
    unittest.main()
