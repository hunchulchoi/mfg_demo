import unittest
from pathlib import Path

import re

ROOT = Path(__file__).resolve().parent.parent
COMPOSE = ROOT / "docker-compose.yml"


class TestDockerCompose(unittest.TestCase):
    def setUp(self):
        self.assertTrue(COMPOSE.exists(), "docker-compose.yml must exist")
        self.text = COMPOSE.read_text(encoding="utf-8")

    def test_services_defined(self):
        """wordpress + db(mariadb) 서비스 정의"""
        self.assertIn("wordpress:", self.text)
        self.assertIn("db:", self.text)
        self.assertRegex(self.text, r"image:\s*mariadb")
        self.assertRegex(self.text, r"image:\s*wordpress")

    def test_ports(self):
        """로컬 접속용 포트 매핑 (8090:80)"""
        self.assertIn('"8090:80"', self.text)

    def test_theme_volume_mount(self):
        """로컬 테마 디렉토리가 컨테이너 themes 경로에 마운트"""
        self.assertIn("./wordpress/wp-content/themes/hanmac-tech", self.text)
        self.assertIn("/var/www/html/wp-content/themes/hanmac-tech", self.text)

    def test_db_env(self):
        """DB 자격증명은 .env 변수 참조 (wordpress↔db 일치)"""
        for var in ["WORDPRESS_DB_HOST", "WORDPRESS_DB_NAME",
                    "WORDPRESS_DB_USER", "WORDPRESS_DB_PASSWORD"]:
            self.assertIn(var, self.text)
        for var in ["MARIADB_DATABASE", "MARIADB_USER", "MARIADB_PASSWORD", "MARIADB_ROOT_PASSWORD"]:
            self.assertIn(var, self.text)
        # .env 변수 보간 사용, 자격증명 하드코딩 금지
        self.assertIn("${DB_NAME}", self.text)
        self.assertIn("${DB_USER}", self.text)
        self.assertIn("${DB_PASSWORD}", self.text)
        self.assertNotIn("localdev_password", self.text)

    def test_db_healthcheck_and_depends(self):
        """wordpress가 db healthcheck 후 기동"""
        self.assertIn("healthcheck", self.text)
        self.assertIn("depends_on", self.text)
        self.assertIn("condition: service_healthy", self.text)

    def test_named_volumes(self):
        """DB 및 wp-content 영속 볼륨 선언"""
        self.assertIn("db_data", self.text)
        self.assertIn("wp_data", self.text)


if __name__ == "__main__":
    unittest.main()
