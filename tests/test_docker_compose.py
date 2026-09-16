import re
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
COMPOSE = ROOT / "docker-compose.yml"


class TestDockerCompose(unittest.TestCase):
    def setUp(self):
        self.assertTrue(COMPOSE.exists(), "docker-compose.yml must exist")
        self.text = COMPOSE.read_text(encoding="utf-8")

    def test_services_defined(self):
        """wordpress 서비스 정의(7.1 버전) 및 외부 공통 MariaDB 사용 (자체 db 컨테이너 없음)"""
        self.assertIn("wordpress:", self.text)
        self.assertRegex(self.text, r"image:\s*wordpress:7\.1")
        self.assertNotIn("\n  db:\n", self.text, "Shared MariaDB must be used, no local db service")

    def test_networks_configuration(self):
        """공통 MariaDB 및 Traefik 외부 네트워크 연결"""
        self.assertIn("mariadb:", self.text)
        self.assertIn("traefik:", self.text)
        self.assertIn("mariadb_default", self.text)
        self.assertIn("traefik_default", self.text)
        self.assertIn("external: true", self.text)

    def test_traefik_labels(self):
        """Traefik 라우팅 및 mfg-demo.devfor.link 연결 라벨 검증"""
        self.assertIn("traefik.enable=true", self.text)
        self.assertIn("traefik.docker.allownonrunning=true", self.text)
        self.assertIn("mfg-demo.devfor.link", self.text)
        self.assertIn("traefik.http.routers.mfg-demo.rule", self.text)
        self.assertIn("traefik.http.routers.mfg-demo.tls=true", self.text)
        self.assertIn("traefik.http.routers.mfg-demo.middlewares=sablier-mfg-demo@file", self.text)
        self.assertIn("traefik.http.services.mfg-demo.loadbalancer.server.port=80", self.text)

    def test_sablier_configuration(self):
        """Sablier 자동 절전/기동 라벨 및 restart 정책 검증"""
        self.assertIn("sablier.enable=true", self.text)
        self.assertIn("sablier.group=mfg-demo", self.text)
        self.assertIn('restart: "no"', self.text)

    def test_portainer_variables_and_no_env_file(self):
        """Portainer 환경변수 주입 사용 (.env 파일 참조 없음)"""
        self.assertNotIn("env_file:", self.text, "Portainer stack variable must be used instead of env_file")
        for var in ["${DB_NAME", "${DB_USER", "${DB_PASSWORD}"]:
            self.assertIn(var, self.text)
        self.assertIn("WORDPRESS_DB_HOST", self.text)
        self.assertIn("WORDPRESS_DB_NAME", self.text)
        self.assertIn("WORDPRESS_DB_USER", self.text)
        self.assertIn("WORDPRESS_DB_PASSWORD", self.text)

    def test_reverse_proxy_ssl_config(self):
        """Traefik 리버스 프록시 뒤 HTTPS 인식을 위한 WP_CONFIG_EXTRA 포함"""
        self.assertIn("HTTP_X_FORWARDED_PROTO", self.text)
        self.assertIn("WORDPRESS_CONFIG_EXTRA", self.text)

    def test_theme_volume_mount(self):
        """테마 디렉토리 마운트 및 wp_data 영속 볼륨 선언"""
        self.assertIn("./wordpress/wp-content/themes/hanmac-tech", self.text)
        self.assertIn("/var/www/html/wp-content/themes/hanmac-tech", self.text)
        self.assertIn("wp_data:", self.text)


if __name__ == "__main__":
    unittest.main()

