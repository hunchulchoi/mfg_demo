<?php
/**
 * Lightweight i18n — Korean source strings keyed dictionary (ko/en/zh/ja).
 * Language resolution: ?lang= param → hmt_lang cookie → Accept-Language → ko.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'HMT_LANGS', array( 'ko', 'en', 'zh', 'ja' ) );

function hmt_lang() {
	static $lang = null;
	if ( null !== $lang ) {
		return $lang;
	}
	if ( isset( $_GET['lang'] ) ) { // phpcs:ignore
		$req = sanitize_key( wp_unslash( $_GET['lang'] ) ); // phpcs:ignore
		if ( in_array( $req, HMT_LANGS, true ) ) {
			$lang = $req;
			if ( ! headers_sent() ) {
				setcookie( 'hmt_lang', $req, time() + 30 * DAY_IN_SECONDS, '/', '', is_ssl(), true );
			}
			return $lang;
		}
	}
	if ( isset( $_COOKIE['hmt_lang'] ) && in_array( $_COOKIE['hmt_lang'], HMT_LANGS, true ) ) {
		return $lang = sanitize_key( $_COOKIE['hmt_lang'] );
	}
	if ( ! empty( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) {
		$accept = strtolower( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ) ) );
		foreach ( array( 'en' => 'en', 'zh' => 'zh', 'ja' => 'ja', 'ko' => 'ko' ) as $code => $needle ) {
			if ( str_contains( $accept, $needle ) ) {
				return $lang = $code;
			}
		}
	}
	return $lang = 'ko';
}

function hmt_lang_url( $code ) {
	return esc_url( add_query_arg( 'lang', $code ) );
}

add_filter( 'language_attributes', 'hmt_language_attributes' );
function hmt_language_attributes( $attrs ) {
	$map   = array( 'ko' => 'ko-KR', 'en' => 'en-US', 'zh' => 'zh-CN', 'ja' => 'ja-JP' );
	$attrs = preg_replace( '/lang="[^"]*"/', 'lang="' . $map[ hmt_lang() ] . '"', $attrs );
	return $attrs;
}

function hmt_t( $key, ...$args ) {
	static $dict = null;
	if ( null === $dict ) {
		$dict = hmt_i18n_dict();
	}
	$lang = hmt_lang();
	$str  = $dict[ $key ][ $lang ] ?? $dict[ $key ]['ko'] ?? $key;
	return $args ? vsprintf( $str, $args ) : $str;
}

function hmt_i18n_dict() {
	return array(
		// ── header / nav ──
		'demo_banner'          => array(
			'ko' => '본 화면은 웹사이트 구조 및 UX 검토를 위한 <strong>데모용 페이지</strong>입니다. 표시된 기업명, 제품 스펙, 특허 번호, 납품 실적은 실제 데이터가 아닌 <strong>가상의 데이터</strong>입니다.',
			'en' => 'This is a <strong>demo page</strong> for reviewing website structure and UX. Company names, product specs, patent numbers, and delivery records shown are <strong>fictional data</strong>.',
			'zh' => '本页面为用于审查网站结构与UX的<strong>演示页面</strong>。所示企业名称、产品规格、专利号、交付业绩均为<strong>虚拟数据</strong>。',
			'ja' => '本画面はウェブサイト構成・UX検討用の<strong>デモページ</strong>です。表示の企業名・製品スペック・特許番号・納品実績は実データではなく<strong>仮想データ</strong>です。',
		),
		'marquee_hec'          => array(
			'ko' => '현대엔지니어링 1차 협력사 (HEC-V-94021)',
			'en' => 'Hyundai Engineering Tier-1 Partner (HEC-V-94021)',
			'zh' => '现代建设一级合作企业 (HEC-V-94021)',
			'ja' => '現代エンジニアリング一次協力会社 (HEC-V-94021)',
		),
		'marquee_root'         => array(
			'ko' => '화성시 지정 뿌리기업',
			'en' => 'Hwaseong City Designated Root Industry',
			'zh' => '华城市指定根基企业',
			'ja' => '華城市指定 根幹企業',
		),
		'marquee_lab'          => array(
			'ko' => '기업부설연구소 보유 (제2019114282호)',
			'en' => 'In-house R&D Center (No. 2019114282)',
			'zh' => '企业附属研究所 (第2019114282号)',
			'ja' => '企業付設研究所保有 (第2019114282号)',
		),
		'marquee_iso'          => array(
			'ko' => 'ISO 9001:2015 품질인증',
			'en' => 'ISO 9001:2015 Certified',
			'zh' => 'ISO 9001:2015 质量认证',
			'ja' => 'ISO 9001:2015 品質認証',
		),
		'marquee_patents'      => array(
			'ko' => '기술특허 7건 공식 등록',
			'en' => '7 Patents Officially Registered',
			'zh' => '技术专利7项正式注册',
			'ja' => '技術特許7件 公式登録',
		),
		'online_quote'         => array(
			'ko' => '온라인 견적',
			'en' => 'Online Quote',
			'zh' => '在线报价',
			'ja' => 'オンライン見積',
		),
		'nav_company'          => array( 'ko' => '회사소개', 'en' => 'About', 'zh' => '公司简介', 'ja' => '会社紹介' ),
		'nav_technology'       => array( 'ko' => '보유기술·특허', 'en' => 'Tech & Patents', 'zh' => '技术与专利', 'ja' => '保有技術・特許' ),
		'nav_products'         => array( 'ko' => '제품 카탈로그', 'en' => 'Products', 'zh' => '产品目录', 'ja' => '製品カタログ' ),
		'nav_oem'              => array( 'ko' => '철구조물 OEM', 'en' => 'Steel OEM', 'zh' => '钢结构OEM', 'ja' => '鉄構造物OEM' ),
		'nav_quote'            => array( 'ko' => '견적 / 도면 문의', 'en' => 'Quote / Drawing', 'zh' => '报价/图纸咨询', 'ja' => '見積・図面相談' ),

		// ── hero ──
		'hero_badge'           => array(
			'ko' => '1994년 설립 · 현대엔지니어링 1차 협력사 정밀 가공 역량',
			'en' => 'Est. 1994 · Hyundai Engineering Tier-1 precision machining',
			'zh' => '1994年成立 · 现代建设一级合作精密加工实力',
			'ja' => '1994年設立 · 現代エンジニアリング一次協力の精密加工力',
		),
		'hero_title_1'         => array(
			'ko' => '화석연료 없는 클린 에너지,',
			'en' => 'Fossil-free clean energy,',
			'zh' => '无化石燃料的清洁能源，',
			'ja' => '化石燃料を使わないクリーンエネルギー、',
		),
		'hero_title_2'         => array(
			'ko' => '하이브리드 자석 보일러',
			'en' => 'Hybrid Magnet Boiler',
			'zh' => '混合磁力锅炉',
			'ja' => 'ハイブリッド磁石ボイラー',
		),
		'hero_desc'            => array(
			'ko' => '30년 철구조물 가공 정밀도와 원천 등록 특허 전자기 유도 열원을 결합했습니다. 기존 등유·가스 대비 <strong>난방·온수 연료비를 최대 45% 절감</strong>하고, 탄소 배출이 없는 무화염 친환경 사업장을 실현합니다.',
			'en' => 'We combine 30 years of steel-structure machining precision with patented electromagnetic induction heating. <strong>Cut heating & hot-water fuel costs up to 45%</strong> versus kerosene/gas, with a flameless, zero-carbon facility.',
			'zh' => '结合30年钢结构加工精度与专利电磁感应热源。相比煤油·燃气<strong>供暖·热水燃料费最高节省45%</strong>，实现无火焰、零碳排放的环保工厂。',
			'ja' => '30年の鉄構造物加工精度と登録特許の電磁誘導熱源を融合。従来の灯油・ガス比で<strong>暖房・給湯燃料費を最大45%削減</strong>し、無炎・脱炭素の環境配慮型事業場を実現します。',
		),
		'hero_m1'              => array( 'ko' => '실측 연료비 절감', 'en' => 'Measured Fuel Savings', 'zh' => '实测燃料费节省', 'ja' => '実測燃料費削減' ),
		'hero_m2'              => array( 'ko' => '열교환 실증 효율', 'en' => 'Proven Heat-Exchange Efficiency', 'zh' => '热交换实证效率', 'ja' => '熱交換実証効率' ),
		'hero_m3'              => array( 'ko' => '등록 특허 기술력', 'en' => 'Registered Patents', 'zh' => '注册专利技术', 'ja' => '登録特許技術力' ),
		'hero_m3_num'          => array( 'ko' => '7건', 'en' => '7', 'zh' => '7项', 'ja' => '7件' ),
		'hero_cta1'            => array( 'ko' => '제품 카탈로그 보기', 'en' => 'View Product Catalog', 'zh' => '查看产品目录', 'ja' => '製品カタログを見る' ),
		'hero_cta2'            => array( 'ko' => '에너지 절감 시뮬레이션', 'en' => 'Energy Savings Simulation', 'zh' => '节能模拟', 'ja' => '省エネシミュレーション' ),
		'hero_spec1'           => array( 'ko' => '정격 출력 용량', 'en' => 'Rated Output', 'zh' => '额定输出容量', 'ja' => '定格出力容量' ),
		'hero_spec2'           => array( 'ko' => '자석 발열 메커니즘', 'en' => 'Magnetic Heating Mechanism', 'zh' => '磁力发热机制', 'ja' => '磁石発熱メカニズム' ),
		'hero_spec2_v'         => array( 'ko' => '영구자석 유도 가열 + 무단변속', 'en' => 'Permanent-magnet induction + variable speed', 'zh' => '永磁感应加热+无级变速', 'ja' => '永久磁石誘導加熱+無段変速' ),
		'hero_spec3'           => array( 'ko' => '추천 적용 분야', 'en' => 'Recommended Applications', 'zh' => '推荐应用领域', 'ja' => '推奨適用分野' ),
		'hero_spec3_v'         => array( 'ko' => '스마트팜 시설원예, 상업건물, 공장 온열', 'en' => 'Smart-farm horticulture, commercial buildings, factory heating', 'zh' => '智慧农场设施园艺、商业建筑、工厂供热', 'ja' => 'スマートファーム施設園芸、商業建築、工場温熱' ),
		'hero_img_alt'         => array( 'ko' => '첨단 제조 공장 및 R&D 연구소 전경', 'en' => 'Advanced manufacturing plant and R&D lab', 'zh' => '先进制造工厂与R&D研究所全景', 'ja' => '先端製造工場およびR&D研究所の全景' ),
		'hero_card_alt'        => array( 'ko' => '하이브리드 자석 보일러 시스템', 'en' => 'Hybrid magnet boiler system', 'zh' => '混合磁力锅炉系统', 'ja' => 'ハイブリッド磁石ボイラーシステム' ),

		// ── pillars ──
		'pillars_title'        => array(
			'ko' => '30년 전통 강구조물 가공과 미래형 청정 열원',
			'en' => '30 Years of Steel Fabrication Meets Next-Gen Clean Heat',
			'zh' => '30年传统钢结构加工与未来清洁热源',
			'ja' => '30年の鉄構造物加工と次世代クリーン熱源',
		),
		'pillars_desc'         => array(
			'ko' => '대기업 1차 협력사 수준의 엄격한 품질 관리 체계를 기반으로, 뿌리 제조업의 든든한 신뢰와 친환경 에너지 기술의 시너지를 창출합니다.',
			'en' => 'Built on tier-1-grade quality control, we combine the trust of a root manufacturer with clean-energy technology.',
			'zh' => '以大企业一级供应商水平的严格质量管理体系为基础，融合根基制造业的信赖与清洁能源技术。',
			'ja' => '大手一次協力会社水準の厳格な品質管理を基盤に、根幹製造業の信頼と環境エネルギー技術のシナジーを創出します。',
		),
		'pillar1_h3'           => array( 'ko' => '하이브리드 자석 보일러 & BLDC 모터', 'en' => 'Hybrid Magnet Boiler & BLDC Motor', 'zh' => '混合磁力锅炉与BLDC电机', 'ja' => 'ハイブリッド磁石ボイラー＆BLDCモーター' ),
		'pillar1_p'            => array(
			'ko' => '기름이나 가스를 직접 연소하지 않는 전자기 유도 발열 특허를 적용했습니다. 화재와 유독가스 배출 위험이 원천 차단되며, 초고효율 BLDC 인버터 제어로 불필요한 전력 소모를 억제합니다.',
			'en' => 'Patented electromagnetic induction heating — no direct combustion of oil or gas. Fire and toxic-gas risks eliminated at the source; ultra-efficient BLDC inverter control suppresses wasted power.',
			'zh' => '采用不直接燃烧油或燃气的电磁感应发热专利。从源头阻断火灾与有毒气体风险，超高效BLDC变频控制抑制多余电耗。',
			'ja' => '油・ガスを直接燃焼しない電磁誘導発熱特許を適用。火災・有毒ガス排出リスクを根源遮断し、超高効率BLDCインバータ制御で無駄な電力を抑制します。',
		),
		'pillar1_li1'          => array( 'ko' => '연소실 없는 100% 무화염 구조로 화재·폭발 위험 차단', 'en' => '100% flameless — no combustion chamber, fire/explosion risk blocked', 'zh' => '无燃烧室100%无火焰结构，阻断火灾·爆炸风险', 'ja' => '燃焼室なし100%無炎構造で火災・爆発リスク遮断' ),
		'pillar1_li2'          => array( 'ko' => '스마트팜·제조공장·상업시설 대용량 온수/난방 공급', 'en' => 'High-capacity hot water/heating for smart farms, factories, commercial sites', 'zh' => '智慧农场·制造工厂·商业设施大容量热水/供暖', 'ja' => 'スマートファーム・製造工場・商業施設へ大容量給湯/暖房' ),
		'pillar1_li3'          => array( 'ko' => 'IoT 스마트 원격 관제 및 이상 시 전원 자동 차단', 'en' => 'IoT remote monitoring with automatic power cutoff on anomaly', 'zh' => 'IoT智能远程监控，异常自动断电', 'ja' => 'IoTスマート遠隔監視、異常時自動電源遮断' ),
		'pillar1_link'         => array( 'ko' => '보일러 및 모터 제품군 자세히 보기', 'en' => 'Explore boiler & motor lineup', 'zh' => '查看锅炉与电机产品线', 'ja' => 'ボイラー・モーター製品群を見る' ),
		'pillar2_h3'           => array( 'ko' => '대형 플랜트 철구조물 OEM 가공', 'en' => 'Large Plant Steel-Structure OEM Fabrication', 'zh' => '大型工厂钢结构OEM加工', 'ja' => '大型プラント鉄構造物OEM加工' ),
		'pillar2_p'            => array(
			'ko' => '1994년부터 30년 이상 현대엔지니어링 협력사로 축적한 대형 강구조물, 파이프랙, 모듈러 프레임 제작 노하우. 20kW 파이버 레이저와 1,000톤 절곡기 인프라로 무결점 납품을 보증합니다.',
			'en' => '30+ years as a Hyundai Engineering partner — large steel structures, pipe racks, modular frames. 20kW fiber laser and 1,000-ton press brake guarantee flawless delivery.',
			'zh' => '自1994年起30余年作为现代建设合作企业积累的大型钢结构、管廊、模块框架制造经验。20kW光纤激光与1000吨折弯机保障无缺陷交付。',
			'ja' => '1994年以来30年以上、現代エンジニアリング協力会社として蓄積した大型鋼構造物・パイプラック・モジュラーフレーム製作ノウハウ。20kWファイバーレーザーと1,000トン曲げ機で無欠点納品を保証。',
		),
		'pillar2_li1'          => array( 'ko' => '현대엔지니어링 등 국내 유수 건설·플랜트 1차 공급 실적', 'en' => 'Tier-1 supply record to Hyundai Engineering and major plant builders', 'zh' => '现代建设等国内一流建设·工厂一级供货业绩', 'ja' => '現代エンジニアリング等 国内有力建設・プラント一次納入実績' ),
		'pillar2_li2'          => array( 'ko' => 'ISO 9001 품질 경영 체계 및 전수 비파괴검사(NDT)', 'en' => 'ISO 9001 QMS and 100% non-destructive testing (NDT)', 'zh' => 'ISO 9001质量体系与全数无损检测(NDT)', 'ja' => 'ISO 9001品質経営体系および全数非破壊検査(NDT)' ),
		'pillar2_li3'          => array( 'ko' => '월간 500톤 이상의 대형 철구조물 제작 인프라 완비', 'en' => '500+ ton/month large steel-structure fabrication infrastructure', 'zh' => '月产500吨以上大型钢结构制造设备', 'ja' => '月間500トン以上の大型鉄構造物製作インフラ完備' ),
		'pillar2_link'         => array( 'ko' => 'OEM 가공 설비 및 공장 현황 확인', 'en' => 'See OEM equipment & facilities', 'zh' => '查看OEM加工设备与工厂现状', 'ja' => 'OEM加工設備・工場現況を確認' ),

		// ── technology ──
		'tech_kicker'          => array( 'ko' => 'Patented Technology', 'en' => 'Patented Technology', 'zh' => '专利技术', 'ja' => '特許技術' ),
		'tech_title'           => array( 'ko' => '%d건의 등록 특허와 실증 기술', 'en' => '%d Registered Patents & Proven Technologies', 'zh' => '%d项注册专利与实证技术', 'ja' => '%d件の登録特許と実証技術' ),
		'tech_side'            => array( 'ko' => '화성시 지정 뿌리기업 | 기업부설연구소 제2019114282호', 'en' => 'Hwaseong Root Industry | R&D Lab No. 2019114282', 'zh' => '华城市根基企业 | 企业附属研究所 第2019114282号', 'ja' => '華城市指定根幹企業 | 企業付設研究所 第2019114282号' ),
		'tech_s1_t'            => array( 'ko' => '고주파 자기장 유도 형성', 'en' => 'High-frequency magnetic induction', 'zh' => '高频磁场感应形成', 'ja' => '高周波磁場誘導形成' ),
		'tech_s1_p'            => array( 'ko' => '특허 배열된 영구자석과 고주파 유도 코일이 강력한 전자기장을 발생시켜 자성 발열 챔버 내부로 손실 없이 전달합니다.', 'en' => 'Patented permanent-magnet array and HF induction coil generate a strong field, delivered loss-free into the magnetic heating chamber.', 'zh' => '专利排列永磁体与高频感应线圈产生强电磁场，无损传递至磁性发热腔体。', 'ja' => '特許配列の永久磁石と高周波誘導コイルが強力な電磁場を発生、磁性発熱チャンバー内へ損失なく伝達。' ),
		'tech_s2_t'            => array( 'ko' => '분자 마찰 기반 초고속 발열', 'en' => 'Ultra-rapid molecular-friction heating', 'zh' => '分子摩擦超高速发热', 'ja' => '分子摩擦ベース超高速発熱' ),
		'tech_s2_p'            => array( 'ko' => '전자기 유도에 의한 분자 진동 마찰열로 순환 유체를 직접 가열하여, 연소 가스 배출 없는 100% 무화염 발열을 실현합니다.', 'en' => 'Molecular vibration friction directly heats the circulating fluid — 100% flameless with zero exhaust gas.', 'zh' => '电磁感应分子振动摩擦热直接加热循环流体，实现无燃烧气体排放的100%无火焰发热。', 'ja' => '電磁誘導による分子振動摩擦熱で循環流体を直接加熱、燃焼ガス排出なしの100%無炎発熱を実現。' ),
		'tech_s3_t'            => array( 'ko' => 'BLDC 무단변속 & 스마트 순환', 'en' => 'BLDC variable speed & smart circulation', 'zh' => 'BLDC无级变速与智能循环', 'ja' => 'BLDC無段変速＆スマート循環' ),
		'tech_s3_p'            => array( 'ko' => '부하에 따라 실시간 회전수를 제어하는 BLDC 모터와 다채널 센서가 요구 수온을 정밀하게 유지하고 대기 전력을 차단합니다.', 'en' => 'Load-adaptive BLDC motor and multi-channel sensors maintain precise outlet temperature and cut standby power.', 'zh' => '随负载实时调速的BLDC电机与多通道传感器精密维持要求水温并切断待机功耗。', 'ja' => '負荷に応じ回転数をリアルタイム制御するBLDCモーターと多チャンネルセンサーが要求水温を精密維持し待機電力を遮断。' ),
		'tech_list_h'          => array( 'ko' => '특허청 공식 등록 특허 목록 (%d건 전체 등록 완료)', 'en' => 'KIPO Officially Registered Patents (all %d registered)', 'zh' => '专利厅正式注册专利列表（全部%d项已注册）', 'ja' => '特許庁公式登録特許リスト（全%d件登録完了）' ),
		'tech_list_side'       => array( 'ko' => '특허청 정식 등록증 보유', 'en' => 'Official KIPO certificates held', 'zh' => '持有专利厅正式注册证', 'ja' => '特許庁正式登録証保有' ),
		'patent_prefix'        => array( 'ko' => '특허 %s', 'en' => 'Patent %s', 'zh' => '专利 %s', 'ja' => '特許 %s' ),
		'no_patents'           => array( 'ko' => '등록된 특허가 없습니다. 관리자 → 특허/인증 관리에서 추가하세요.', 'en' => 'No patents registered. Add them in Admin → Patents.', 'zh' => '暂无注册专利，请在管理后台添加。', 'ja' => '登録特許がありません。管理画面から追加してください。' ),

		// ── products ──
		'prod_kicker'          => array( 'ko' => 'Product Catalog', 'en' => 'Product Catalog', 'zh' => '产品目录', 'ja' => '製品カタログ' ),
		'prod_title'           => array( 'ko' => '현장 맞춤형 고효율 라인업', 'en' => 'High-Efficiency Lineup Tailored to Your Site', 'zh' => '现场定制高效产品线', 'ja' => '現場別カスタム高効率ラインアップ' ),
		'prod_desc'            => array( 'ko' => '상업 시설부터 대단지 시설원예, 대형 플랜트까지 완벽하게 대응합니다.', 'en' => 'From commercial facilities to large horticulture complexes and industrial plants.', 'zh' => '从商业设施到大型设施园艺、大型工厂均可对应。', 'ja' => '商業施設から大規模施設園芸、大型プラントまで完璧に対応。' ),
		'cta_default'          => array( 'ko' => '견적 문의', 'en' => 'Request Quote', 'zh' => '询价', 'ja' => '見積依頼' ),
		'pdf_default'          => array( 'ko' => '%s PDF 다운로드', 'en' => 'Download %s PDF', 'zh' => '下载%s PDF', 'ja' => '%s PDFダウンロード' ),
		'pdf_catalog'          => array( 'ko' => 'PDF 카탈로그', 'en' => 'PDF Catalog', 'zh' => 'PDF目录', 'ja' => 'PDFカタログ' ),
		'pdf_title_attr'       => array( 'ko' => '카탈로그 PDF', 'en' => 'Catalog PDF', 'zh' => '产品目录PDF', 'ja' => 'カタログPDF' ),
		'pdf_pending'          => array( 'ko' => 'PDF는 준비 중입니다.', 'en' => 'PDF is in preparation.', 'zh' => 'PDF正在准备中。', 'ja' => 'PDFは準備中です。' ),
		'prod_alt'             => array( 'ko' => '%s %s 실물', 'en' => '%s %s product photo', 'zh' => '%s %s 实物', 'ja' => '%s %s 実機' ),
		'no_products'          => array( 'ko' => '등록된 제품이 없습니다. 관리자 → 제품 관리에서 추가하세요.', 'en' => 'No products registered. Add them in Admin → Products.', 'zh' => '暂无产品，请在管理后台添加。', 'ja' => '登録製品がありません。管理画面から追加してください。' ),

		// ── oem ──
		'oem_kicker'           => array( 'ko' => '30-Year Heritage in Heavy Steel Structures', 'en' => '30-Year Heritage in Heavy Steel Structures', 'zh' => '30年重型钢结构传承', 'ja' => '重量鉄構造物30年の歴史' ),
		'oem_title_1'          => array( 'ko' => '현대엔지니어링 1차 협력사', 'en' => 'Hyundai Engineering Tier-1 Partner', 'zh' => '现代建设一级合作企业', 'ja' => '現代エンジニアリング一次協力会社' ),
		'oem_title_2'          => array( 'ko' => '무결점 정밀 철구조물 OEM', 'en' => 'Flawless Precision Steel OEM', 'zh' => '无缺陷精密钢结构OEM', 'ja' => '無欠点精密鉄構造物OEM' ),
		'oem_desc'             => array(
			'ko' => '1994년 설립 이후 30년 동안 국내 대표 플랜트·건설사들의 핵심 파트너로 동반 성장해 왔습니다. 제1·2공장(화성시 남양읍·향남읍)의 대규모 일관 생산 인프라와 20kW 레이저, 1,000톤 유압 절곡기를 통해 규격 외 특수 강구조물도 정밀하게 생산 납품합니다.',
			'en' => 'Since 1994 we have grown alongside Korea\'s leading plant and construction firms. Integrated production at Plants 1·2 (Hwaseong) with 20kW laser and 1,000-ton press brake delivers even non-standard structures precisely.',
			'zh' => '自1994年成立30年来，作为韩国代表性工厂·建设企业的核心伙伴共同成长。第1·2工厂（华城市）大规模一贯生产体系、20kW激光与1000吨液压折弯机，可精密生产交付非标特殊钢结构。',
			'ja' => '1994年設立以来30年間、国内代表プラント・建設会社の中核パートナーとして共に成長。第1・2工場（華城市）の大規模一貫生産体制と20kWレーザー、1,000トン油圧曲げ機で規格外特殊鋼構造物も精密に生産納品。',
		),
		'oem_b1_t'             => array( 'ko' => '검증된 실적', 'en' => 'Proven Track Record', 'zh' => '已验证业绩', 'ja' => '検証済み実績' ),
		'oem_b1_p'             => array( 'ko' => '현대엔지니어링 석유화학 플랜트 모듈, 대형 반도체 클린룸 구조물 프레임 납품', 'en' => 'Petrochemical plant modules for Hyundai Engineering; large semiconductor cleanroom frames', 'zh' => '现代建设石化工厂模块、大型半导体洁净室结构框架交付', 'ja' => '現代エンジニアリング石油化学プラントモジュール、大型半導体クリーンルーム構造フレーム納品' ),
		'oem_b2_t'             => array( 'ko' => '품질 인증', 'en' => 'Quality Certifications', 'zh' => '质量认证', 'ja' => '品質認証' ),
		'oem_b2_p'             => array( 'ko' => 'ISO 9001:2015, 화성시 지정 뿌리기업, 용접사 전원 WPS/PQR 자격 보유', 'en' => 'ISO 9001:2015, Hwaseong Root Industry, all welders WPS/PQR qualified', 'zh' => 'ISO 9001:2015、华城市根基企业、全体焊工持WPS/PQR资格', 'ja' => 'ISO 9001:2015、華城市根幹企業、溶接士全員WPS/PQR資格保有' ),
		'oem_img_alt'          => array( 'ko' => '대형 철구조물 가공 공장 전경', 'en' => 'Large steel-structure fabrication plant', 'zh' => '大型钢结构加工厂全景', 'ja' => '大型鉄構造物加工工場の全景' ),
		'oem_img_cap'          => array( 'ko' => '화성 제1·2공장 대형 강구조물 일관 제작 라인', 'en' => 'Hwaseong Plants 1·2 integrated large steel-structure line', 'zh' => '华城第1·2工厂大型钢结构一贯制作产线', 'ja' => '華城第1・2工場 大型鋼構造物一貫製作ライン' ),
		'oem_eq1'              => array( 'ko' => '20kW 초고출력 광섬유 레이저 절단기', 'en' => '20kW high-power fiber laser cutter', 'zh' => '20kW高功率光纤激光切割机', 'ja' => '20kW 高出力ファイバーレーザー切断機' ),
		'oem_eq1_v'            => array( 'ko' => '최대 두께 50mm 절단', 'en' => 'Cuts up to 50mm thick', 'zh' => '最大切割厚度50mm', 'ja' => '最大板厚50mm切断' ),
		'oem_eq2'              => array( 'ko' => '1,000톤 CNC 대형 유압 절곡기', 'en' => '1,000-ton CNC hydraulic press brake', 'zh' => '1000吨CNC大型液压折弯机', 'ja' => '1,000トン CNC大型油圧曲げ機' ),
		'oem_eq2_v'            => array( 'ko' => '길이 8,000mm 벤딩', 'en' => 'Bends up to 8,000mm', 'zh' => '可折弯长度8,000mm', 'ja' => '長さ8,000mmベンディング' ),
		'oem_eq3'              => array( 'ko' => '다관절 6축 자동 아크 용접 로봇 (8기)', 'en' => '6-axis articulated arc-welding robots (×8)', 'zh' => '多关节6轴自动弧焊机器人（8台）', 'ja' => '多関節6軸自動アーク溶接ロボット（8基）' ),
		'oem_eq3_v'            => array( 'ko' => '균일 비드 및 100% NDT 합격', 'en' => 'Uniform beads, 100% NDT pass', 'zh' => '均匀焊道，100% NDT合格', 'ja' => '均一ビード、100% NDT合格' ),
		'oem_link'             => array( 'ko' => 'OEM 도면 검토 및 견적 문의하기', 'en' => 'Request OEM drawing review & quote', 'zh' => 'OEM图纸审查与报价咨询', 'ja' => 'OEM図面検討・見積相談' ),

		// ── contact form ──
		'contact_kicker'       => array( 'ko' => 'Direct Inquiry', 'en' => 'Direct Inquiry', 'zh' => '直接咨询', 'ja' => '直接お問い合わせ' ),
		'contact_title'        => array( 'ko' => 'B2B 맞춤 견적 및 설치 타당성 검토 요청', 'en' => 'Request a B2B Quote & Feasibility Review', 'zh' => '申请B2B定制报价与安装可行性评估', 'ja' => 'B2Bカスタム見積・設置妥当性検討の依頼' ),
		'contact_desc'         => array( 'ko' => '현장 환경과 요구 사양을 남겨주시면 담당 수석 엔지니어가 24시간 내 회신드립니다.', 'en' => 'Share your site conditions and specs — a senior engineer will reply within 24 hours.', 'zh' => '请留下现场环境与需求规格，主管资深工程师将在24小时内回复。', 'ja' => '現場環境と要求仕様をご記入いただければ、担当シニアエンジニアが24時間以内に回答します。' ),
		'contact_ok'           => array( 'ko' => '견적 신청이 정상 접수되었습니다. 담당 엔지니어가 확인 후 회신드립니다.', 'en' => 'Your inquiry has been received. An engineer will respond shortly.', 'zh' => '报价申请已受理，工程师确认后将回复。', 'ja' => '見積依頼を受け付けました。担当エンジニアが確認後ご連絡します。' ),
		'contact_ratelimit'    => array( 'ko' => '요청이 너무 많습니다. 잠시 후 다시 시도해주세요.', 'en' => 'Too many requests. Please try again later.', 'zh' => '请求过于频繁，请稍后重试。', 'ja' => 'リクエストが多すぎます。しばらくしてから再試行してください。' ),
		'contact_error'        => array( 'ko' => '필수 항목을 확인해주세요. 접수에 실패했습니다.', 'en' => 'Submission failed — please check required fields.', 'zh' => '提交失败，请检查必填项。', 'ja' => '必須項目をご確認ください。送信に失敗しました。' ),
		'f_product'            => array( 'ko' => '1. 문의 제품군 선택 *', 'en' => '1. Select product line *', 'zh' => '1. 选择咨询产品线 *', 'ja' => '1. お問い合わせ製品群 *' ),
		'pt_boiler'            => array( 'ko' => '자석 보일러', 'en' => 'Magnet Boiler', 'zh' => '磁力锅炉', 'ja' => '磁石ボイラー' ),
		'pt_bldc'              => array( 'ko' => 'BLDC 모터', 'en' => 'BLDC Motor', 'zh' => 'BLDC电机', 'ja' => 'BLDCモーター' ),
		'pt_steel'             => array( 'ko' => '철구조물 OEM', 'en' => 'Steel OEM', 'zh' => '钢结构OEM', 'ja' => '鉄構造物OEM' ),
		'pt_other'             => array( 'ko' => '기타/유지보수', 'en' => 'Other/Maintenance', 'zh' => '其他/维护', 'ja' => 'その他/保守' ),
		'f_env'                => array( 'ko' => '설치 환경 / 현장 용도', 'en' => 'Installation environment / use', 'zh' => '安装环境/现场用途', 'ja' => '設置環境／現場用途' ),
		'env_farm'             => array( 'ko' => '스마트팜 / 농업용 온실', 'en' => 'Smart farm / greenhouse', 'zh' => '智慧农场/农业温室', 'ja' => 'スマートファーム／農業用温室' ),
		'env_factory'          => array( 'ko' => '제조 공장 / 산업 플랜트', 'en' => 'Factory / industrial plant', 'zh' => '制造工厂/工业装置', 'ja' => '製造工場／産業プラント' ),
		'env_commercial'       => array( 'ko' => '상업 시설 / 호텔 / 기숙사', 'en' => 'Commercial / hotel / dormitory', 'zh' => '商业设施/酒店/宿舍', 'ja' => '商業施設／ホテル／寮' ),
		'env_other'            => array( 'ko' => '기타 특수 시설', 'en' => 'Other special facility', 'zh' => '其他特殊设施', 'ja' => 'その他特殊施設' ),
		'f_capacity'           => array( 'ko' => '예상 요구 용량 (선택)', 'en' => 'Required capacity (optional)', 'zh' => '预计需求容量（可选）', 'ja' => '想定必要容量（任意）' ),
		'f_company'            => array( 'ko' => '회사명 / 단체명 *', 'en' => 'Company / organization *', 'zh' => '公司/团体名称 *', 'ja' => '会社名／団体名 *' ),
		'f_person'             => array( 'ko' => '담당자 성함 / 직책 *', 'en' => 'Contact name / title *', 'zh' => '负责人姓名/职务 *', 'ja' => '担当者名／役職 *' ),
		'f_phone'              => array( 'ko' => '연락처 *', 'en' => 'Phone *', 'zh' => '联系方式 *', 'ja' => '連絡先 *' ),
		'f_message'            => array( 'ko' => '요청 사항 및 기존 열원 현황', 'en' => 'Requirements & current heat source', 'zh' => '需求事项与现有热源现状', 'ja' => 'ご要望および既存熱源の状況' ),
		'f_message_ph'         => array( 'ko' => '기존 사용 보일러(등유/가스) 월 연료비나 배관 상태, 또는 요구 도면 사항을 적어주시면 정확한 절감 시뮬레이션이 가능합니다.', 'en' => 'Current boiler fuel cost (kerosene/gas), piping condition, or drawing requirements help us run an accurate savings simulation.', 'zh' => '请填写现有锅炉（煤油/燃气）月燃料费、管道状态或图纸要求，以便准确模拟节省效果。', 'ja' => '現行ボイラー（灯油/ガス）の月間燃料費や配管状態、図面要求事項をご記入いただくと正確な削減シミュレーションが可能です。' ),
		'f_file'               => array( 'ko' => '도면 / 사양서 첨부 (선택, 최대 30MB)', 'en' => 'Attach drawings / specs (optional, max 30MB)', 'zh' => '附件图纸/规格书（可选，最大30MB）', 'ja' => '図面／仕様書添付（任意、最大30MB）' ),
		'f_file_hint'          => array( 'ko' => 'CAD(.dwg), PDF, ZIP 파일 지원 (클릭하여 파일 업로드)', 'en' => 'CAD(.dwg), PDF, ZIP supported (click to upload)', 'zh' => '支持CAD(.dwg)、PDF、ZIP（点击上传）', 'ja' => 'CAD(.dwg)、PDF、ZIP対応（クリックでアップロード）' ),
		'f_privacy'            => array( 'ko' => '고객 정보는 견적 산출 외 목적으로 사용되지 않습니다.', 'en' => 'Your information is used only for quotation purposes.', 'zh' => '客户信息仅用于报价核算。', 'ja' => 'お客様情報は見積算出以外の目的には使用しません。' ),
		'f_submit'             => array( 'ko' => '견적 요청 접수하기', 'en' => 'Submit Quote Request', 'zh' => '提交报价申请', 'ja' => '見積依頼を送信' ),

		// ── cert popup ──
		'cert_title'           => array( 'ko' => 'AI기반 하이브리드 자석보일러', 'en' => 'AI Hybrid Magnet Boiler', 'zh' => 'AI混合磁力锅炉', 'ja' => 'AIハイブリッド磁石ボイラー' ),
		'cert_headline'        => array( 'ko' => '국가 공인 기술·제품 인증 동시 획득', 'en' => 'Dual National Technology & Product Certifications', 'zh' => '同时获得国家公认技术与产品认证', 'ja' => '国家公認 技術・製品認証を同時取得' ),
		'cert_net'             => array( 'ko' => '신기술지정', 'en' => 'New Excellent Technology', 'zh' => '新技术指定', 'ja' => '新技術指定' ),
		'cert_nep'             => array( 'ko' => '신제품지정', 'en' => 'New Excellent Product', 'zh' => '新产品指定', 'ja' => '新製品指定' ),
		'cert_no'              => array( 'ko' => '제 %s호', 'en' => 'No. %s', 'zh' => '第%s号', 'ja' => '第%s号' ),
		'cert_net_desc'        => array( 'ko' => '고주파 전자기 유도 AI 제어 열원 기술', 'en' => 'HF electromagnetic-induction AI-controlled heat source', 'zh' => '高频电磁感应AI控制热源技术', 'ja' => '高周波電磁誘導AI制御熱源技術' ),
		'cert_nep_desc'        => array( 'ko' => 'HMB 시리즈 하이브리드 자석 보일러', 'en' => 'HMB series hybrid magnet boiler', 'zh' => 'HMB系列混合磁力锅炉', 'ja' => 'HMBシリーズ ハイブリッド磁石ボイラー' ),
		'cert_disclaimer'      => array( 'ko' => '※ 표시된 인증 번호는 데모용 가상 데이터입니다.', 'en' => '※ Certification numbers shown are fictional demo data.', 'zh' => '※ 所示认证编号为演示虚拟数据。', 'ja' => '※ 表示の認証番号はデモ用仮想データです。' ),
		'cert_hide_today'      => array( 'ko' => '오늘 하루 보지 않기', 'en' => "Don't show again today", 'zh' => '今天不再显示', 'ja' => '今日は表示しない' ),
		'cert_close'           => array( 'ko' => '닫기', 'en' => 'Close', 'zh' => '关闭', 'ja' => '閉じる' ),
		'cert_close_aria'      => array( 'ko' => '팝업 닫기', 'en' => 'Close popup', 'zh' => '关闭弹窗', 'ja' => 'ポップアップを閉じる' ),
		'cert_net_alt'         => array( 'ko' => 'NeT 신기술지정 마크', 'en' => 'NeT mark', 'zh' => 'NeT标志', 'ja' => 'NeTマーク' ),
		'cert_nep_alt'         => array( 'ko' => 'NeP 신제품지정 마크', 'en' => 'NeP mark', 'zh' => 'NeP标志', 'ja' => 'NePマーク' ),

		// ── footer ──
		'f_company_name'       => array( 'ko' => '(주)한맥테크놀로지', 'en' => 'Hanmac Technology Co., Ltd.', 'zh' => 'Hanmac Technology株式会社', 'ja' => 'Hanmac Technology株式会社' ),
		'f_tagline'            => array( 'ko' => '30년 철구조물 가공 신뢰와 고주파 유도 자석 보일러 기술', 'en' => '30 years of trusted steel fabrication and HF-induction magnet boiler technology', 'zh' => '30年钢结构加工信赖与高频感应磁力锅炉技术', 'ja' => '30年の鉄構造物加工信頼と高周波誘導磁石ボイラー技術' ),
		'f_partner'            => array( 'ko' => '현대엔지니어링 1차 협력사 | 화성시 뿌리기업', 'en' => 'Hyundai Engineering Tier-1 Partner | Hwaseong Root Industry', 'zh' => '现代建设一级合作企业 | 华城市根基企业', 'ja' => '現代エンジニアリング一次協力会社 | 華城市根幹企業' ),
		'f_hq'                 => array( 'ko' => '본사 및 제1공장', 'en' => 'HQ & Plant 1', 'zh' => '总部与第1工厂', 'ja' => '本社・第1工場' ),
		'f_addr1'              => array( 'ko' => '경기도 화성시 남양읍 현대기아로 452번길 18', 'en' => '18, Hyundaegia-ro 452beon-gil, Namyang-eup, Hwaseong, Gyeonggi-do', 'zh' => '京畿道华城市南阳邑现代起亚路452番街18', 'ja' => '京畿道華城市南陽邑ヒュンダイ起亜路452番キル18' ),
		'f_p2'                 => array( 'ko' => '제2공장 및 R&D센터', 'en' => 'Plant 2 & R&D Center', 'zh' => '第2工厂与R&D中心', 'ja' => '第2工場・R&Dセンター' ),
		'f_addr2'              => array( 'ko' => '경기도 화성시 향남읍 발안공단로 82', 'en' => '82, Baran-industrial-ro, Hyangnam-eup, Hwaseong, Gyeonggi-do', 'zh' => '京畿道华城市乡南邑发安工业园路82', 'ja' => '京畿道華城市郷南邑バラン産団路82' ),
		'f_certs'              => array( 'ko' => '인증 현황', 'en' => 'Certifications', 'zh' => '认证现状', 'ja' => '認証状況' ),
		'f_cert1'              => array( 'ko' => 'ISO 9001:2015 품질인증', 'en' => 'ISO 9001:2015 Quality Certification', 'zh' => 'ISO 9001:2015质量认证', 'ja' => 'ISO 9001:2015品質認証' ),
		'f_cert2'              => array( 'ko' => '기술특허 7건 공식 등록', 'en' => '7 Officially Registered Patents', 'zh' => '技术专利7项正式注册', 'ja' => '技術特許7件公式登録' ),
		'f_cert3'              => array( 'ko' => '중소벤처기업부 벤처기업 인증', 'en' => 'MSS Venture Business Certification', 'zh' => '中小风险企业部风投企业认证', 'ja' => '中小ベンチャー企業部ベンチャー認証' ),
		'f_privacy_link'       => array( 'ko' => '개인정보처리방침', 'en' => 'Privacy Policy', 'zh' => '隐私政策', 'ja' => 'プライバシーポリシー' ),
		'f_terms'              => array( 'ko' => '이용약관', 'en' => 'Terms of Use', 'zh' => '使用条款', 'ja' => '利用規約' ),

		// ── seed product content ──
		'산업용 하이브리드 자석 보일러' => array( 'en' => 'Industrial Hybrid Magnet Boiler', 'zh' => '工业用混合磁力锅炉', 'ja' => '産業用ハイブリッド磁石ボイラー' ),
		'도장 라인, 부품 세척, 식품 가공 등 105℃ 고온 온수를 연속 공급하는 무화염 산업용 열원 설비' => array( 'en' => 'Flameless industrial heat source supplying continuous 105°C hot water for coating lines, parts washing, food processing', 'zh' => '为涂装线、零件清洗、食品加工等连续供应105℃高温热水的无火焰工业热源设备', 'ja' => '塗装ライン・部品洗浄・食品加工などに105℃高温給湯を連続供給する無炎産業用熱源設備' ),
		'공장 공정·플랜트 표준' => array( 'en' => 'Factory Process / Plant Standard', 'zh' => '工厂工艺·装置标准', 'ja' => '工場プロセス・プラント標準' ),
		'상세 견적 문의' => array( 'en' => 'Detailed Quote Inquiry', 'zh' => '详细报价咨询', 'ja' => '詳細見積相談' ),
		'정격 용량' => array( 'en' => 'Rated Capacity', 'zh' => '额定容量', 'ja' => '定格容量' ),
		'소비 전력' => array( 'en' => 'Power Consumption', 'zh' => '功耗', 'ja' => '消費電力' ),
		'최고 출수온도' => array( 'en' => 'Max Outlet Temp', 'zh' => '最高出水温度', 'ja' => '最高出湯温度' ),
		'인허가 규격' => array( 'en' => 'Certification Spec', 'zh' => '许可规格', 'ja' => '認可規格' ),
		'압력용기 면제' => array( 'en' => 'Pressure-vessel exempt', 'zh' => '压力容器豁免', 'ja' => '圧力容器免除' ),
		'상업·스마트팜 자석 보일러' => array( 'en' => 'Commercial / Smart-Farm Magnet Boiler', 'zh' => '商业·智慧农场磁力锅炉', 'ja' => '商用・スマートファーム磁石ボイラー' ),
		'면세 등유 대비 난방비 45% 절감, 시설하우스 및 상업시설 최적화' => array( 'en' => '45% heating cost savings vs tax-free kerosene; optimized for greenhouses & commercial sites', 'zh' => '较免税煤油节省45%取暖费，温室与商业设施优化', 'ja' => '免税灯油比 暖房費45%削減、施設ハウス・商業施設に最適化' ),
		'스마트팜 추천' => array( 'en' => 'Smart-Farm Pick', 'zh' => '智慧农场推荐', 'ja' => 'スマートファーム推奨' ),
		'견적 요청하기' => array( 'en' => 'Request Quote', 'zh' => '申请报价', 'ja' => '見積依頼' ),
		'실증 효율' => array( 'en' => 'Proven Efficiency', 'zh' => '实证效率', 'ja' => '実証効率' ),
		'초대용량 산업 열원' => array( 'en' => 'Ultra-Capacity Industrial Heat Source', 'zh' => '超大容量工业热源', 'ja' => '超大容量産業熱源' ),
		'500,000 kcal/h 초대용량 복합 모듈, 중앙집중식 병렬 연결 지원' => array( 'en' => '500,000 kcal/h modular unit with centralized parallel connection', 'zh' => '500,000 kcal/h超大容量复合模块，支持集中并联', 'ja' => '500,000 kcal/h超大容量複合モジュール、集中式並列接続対応' ),
		'지역난방·대단지' => array( 'en' => 'District Heating / Large Complexes', 'zh' => '区域供暖·大型园区', 'ja' => '地域暖房・大規模団地' ),
		'맞춤 사양 설계 문의' => array( 'en' => 'Custom Spec Design Inquiry', 'zh' => '定制规格设计咨询', 'ja' => 'カスタム仕様設計相談' ),
		'출수 온도' => array( 'en' => 'Outlet Temperature', 'zh' => '出水温度', 'ja' => '出湯温度' ),
		'특허 연동' => array( 'en' => 'Linked Patent', 'zh' => '关联专利', 'ja' => '連携特許' ),
		'산업용 고효율 BLDC 모터' => array( 'en' => 'Industrial High-Efficiency BLDC Motor', 'zh' => '工业高效BLDC电机', 'ja' => '産業用高効率BLDCモーター' ),
		'정밀 서보(750W)부터 산업 펌프·공조용(3.7kW), 전력 28% 절감' => array( 'en' => 'From 750W precision servo to 3.7kW pumps/HVAC — 28% power savings', 'zh' => '从750W精密伺服到3.7kW工业泵·空调，省电28%', 'ja' => '精密サーボ(750W)から産業ポンプ・空調用(3.7kW)まで、電力28%削減' ),
		'IE4 초프리미엄' => array( 'en' => 'IE4 Super Premium', 'zh' => 'IE4超高效', 'ja' => 'IE4スーパープレミアム' ),
		'보호 등급' => array( 'en' => 'Protection Rating', 'zh' => '防护等级', 'ja' => '保護等級' ),
		'소음 수준' => array( 'en' => 'Noise Level', 'zh' => '噪音水平', 'ja' => '騒音レベル' ),
		'대형 플랜트 철구조물 OEM' => array( 'en' => 'Large Plant Steel-Structure OEM', 'zh' => '大型工厂钢结构OEM', 'ja' => '大型プラント鉄構造物OEM' ),
		'30년 가공 노하우 파이프랙·모듈러 프레임, 월 500톤 CAPA' => array( 'en' => '30-year fabrication know-how — pipe racks & modular frames, 500t/month capacity', 'zh' => '30年加工经验管廊·模块框架，月产能500吨', 'ja' => '30年の加工ノウハウ、パイプラック・モジュラーフレーム、月産500トン' ),
		'1차 협력사 품질' => array( 'en' => 'Tier-1 Partner Quality', 'zh' => '一级合作企业品质', 'ja' => '一次協力会社品質' ),
		'도면 견적' => array( 'en' => 'Drawing Quote', 'zh' => '图纸报价', 'ja' => '図面見積' ),
		'레이저 가공' => array( 'en' => 'Laser Machining', 'zh' => '激光加工', 'ja' => 'レーザー加工' ),
		'품질 검사' => array( 'en' => 'Quality Inspection', 'zh' => '质量检测', 'ja' => '品質検査' ),

		// ── seed patents ──
		'고주파 전자기 유도 방식의 고효율 자석 보일러 열교환기' => array( 'en' => 'High-efficiency magnet boiler heat exchanger using HF electromagnetic induction', 'zh' => '高频电磁感应式高效磁力锅炉热交换器', 'ja' => '高周波電磁誘導方式の高効率磁石ボイラー熱交換器' ),
		'자성체 회전 마찰열 증폭 메커니즘 및 열매체 순환 구조' => array( 'en' => 'Magnetic-rotation friction-heat amplification mechanism & heat-medium circulation', 'zh' => '磁体旋转摩擦热放大机制及热媒循环结构', 'ja' => '磁性体回転摩擦熱増幅メカニズムおよび熱媒体循環構造' ),
		'지능형 BLDC 모터 기반 마그네틱 보일러 무단 변속 제어 시스템' => array( 'en' => 'Intelligent BLDC-based magnetic boiler variable-speed control system', 'zh' => '基于智能BLDC电机的磁力锅炉无级变速控制系统', 'ja' => '知能型BLDCモーターベース磁気ボイラー無段変速制御システム' ),
		'산업용 자석 보일러의 스케일 방지 및 슬러지 자동 배출 밸브' => array( 'en' => 'Scale prevention & auto sludge-discharge valve for industrial magnet boilers', 'zh' => '工业磁力锅炉防垢及污泥自动排放阀', 'ja' => '産業用磁石ボイラーのスケール防止・スラッジ自動排出バルブ' ),
		'대형 플랜트용 모듈러 철구조물 고강도 3축 접합 브래킷' => array( 'en' => 'High-strength tri-axial joint bracket for modular plant steel structures', 'zh' => '大型工厂模块化钢结构高强度三轴连接支架', 'ja' => '大型プラント用モジュラー鉄構造物高強度3軸接合ブラケット' ),
		'AI 센서 기반 다채널 온도 예측 및 원격 과열 방지 안전 시스템' => array( 'en' => 'AI-sensor multi-channel temperature prediction & remote overheat-protection system', 'zh' => '基于AI传感器的多通道温度预测及远程防过热安全系统', 'ja' => 'AIセンサーベース多チャンネル温度予測・遠隔過熱防止安全システム' ),
		'스마트팜 시설하우스용 하이브리드 지열-자석 복합 열원 제어기' => array( 'en' => 'Hybrid geothermal-magnet heat source controller for smart-farm greenhouses', 'zh' => '智慧农场温室用混合地热-磁力复合热源控制器', 'ja' => 'スマートファーム施設ハウス用ハイブリッド地熱-磁石複合熱源制御器' ),
		'적용 모델' => array( 'en' => 'Applied models', 'zh' => '适用型号', 'ja' => '適用モデル' ),
		'적용 분야' => array( 'en' => 'Applied field', 'zh' => '适用领域', 'ja' => '適用分野' ),
	);
}
