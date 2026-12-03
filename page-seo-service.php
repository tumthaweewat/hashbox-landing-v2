<?php
/**
 * Template Name: Service: รับทำ SEO
 *
 * Thai money page for the "รับทำ seo" query cluster. Assign this
 * template to a WP Page at /services/seo/ (parent: /services/).
 * Content converted from hashbox-seo-stack/content/p1-service-seo.md —
 * FAQ array below is the single source of truth for both the visible
 * accordion and the FAQPage JSON-LD.
 *
 * Rank Math: Title=รับทำ SEO สายเทคนิค วัดผลจาก Search Console ของคุณ | Hashbox,
 * Description=รับทำ SEO สายเทคนิค เริ่ม 29,900 บาท/เดือน ตรวจ Technical SEO ฟรีก่อนเซ็นสัญญา · Core Web Vitals, Schema, Local SEO · การันตี "ไม่โต ไม่จ่าย" เก็บข้อมูลอันดับรายวัน
 * (Title/description ตัวจริงเขียนลง rank_math_* post meta โดย
 * hashbox_sync_new_service_pages_rankmath_meta() ใน functions.php —
 * บล็อกนี้เป็น reference ต้องแก้ให้ตรงกันทั้งสองที่
 * ตั้งแต่ 2026-12-03 title ของเพจ 179 แก้ด้วยมือใน Rank Math ให้ตรงกับ map
 * ใน hashbox_get_seo_metadata() ไม่มี sync เขียนให้)
 *
 * ราคา: จุดเริ่มต้นที่เผยแพร่ต่อสาธารณะคือ 29,900 บาทต่อเดือน (ตัวเลขเดียว
 * ที่ approve แล้ว) ปรากฏใน hero, answer box, ตารางเทียบ, section #pricing,
 * FAQ ข้อแรก และ Offer ใน Service JSON-LD — แก้ต้องแก้ให้ครบทุกจุด
 *
 * @package Hashbox_Studio_V2
 */

get_header();

$page_url     = get_permalink();
$services_url = home_url( '/services/' );
$desc         = 'รับทำ SEO สายเทคนิค เริ่ม 29,900 บาท/เดือน ตรวจ Technical SEO ฟรีก่อนเซ็นสัญญา · Core Web Vitals, Schema, Local SEO · การันตี "ไม่โต ไม่จ่าย" เก็บข้อมูลอันดับรายวัน';

// จุดเริ่มต้นราคาที่เผยแพร่ (retainer รายเดือน) — ใช้ร่วมกันระหว่างข้อความบนหน้าและ Offer schema.
$price_from     = 29900;
$price_from_txt = number_format( $price_from ) . ' บาทต่อเดือน';

$author_name     = hashbox_founder_name();
$author_role     = hashbox_founder_job_title();
$author_linkedin = hashbox_founder_linkedin();
$author_bio      = '17 ปีประสบการณ์ Technical SEO + Performance Engineering · ผ่านโปรเจกต์ SEO migration 50+ เคส · Cert: Google Analytics, Search Console, Cloudflare Performance Engineer';

$faqs = array(
    array( 'q' => 'รับทำ SEO ราคาเท่าไหร่?', 'a' => 'บริการรับทำ SEO ของ Hashbox เริ่มต้นที่ 29,900 บาทต่อเดือน สำหรับงาน SEO ต่อเนื่อง ครอบคลุมงานด้าน Technical SEO, Core Web Vitals, Schema Markup, Content/On-page และ GEO/AI Overview ตาม scope ที่ตกลงกันหลัง audit เราเก็บอันดับคีย์เวิร์ดรายวันและติดตามการอ้างอิงใน AI Overview ราคาไม่รวม VAT 7% · ราคาจริงขึ้นกับ scope ของแต่ละเว็บ — จำนวนหน้า สภาพ technical ปัจจุบัน ความยากของคีย์เวิร์ด และคู่แข่งในตลาด เราไม่ขายแพ็กเกจตายตัวเพราะเว็บแต่ละแบบต้องการงานไม่เท่ากัน วิธีที่แฟร์ที่สุดคือเริ่มจาก SEO Audit ฟรี แล้วเราเสนอราคาตามงานที่จำเป็นจริงๆ' ),
    array( 'q' => 'เริ่มเห็นอันดับ Google เปลี่ยนแปลงได้เมื่อไร และขึ้นอยู่กับอะไรบ้าง?', 'a' => 'อันดับอาจเริ่มขยับต่างเวลากัน ขึ้นอยู่กับสภาพเว็บ เนื้อหา และการแข่งขันของคำค้น ทีมติดตามอันดับ Google ทุกวัน และใช้ข้อมูลจาก Search Console ดูจำนวนครั้งที่เว็บแสดงผลกับจำนวนคำค้นใน 20 อันดับแรก ส่วนรอบประเมินตามการันตีอธิบายไว้ในข้อถัดไป' ),
    array( 'q' => 'การันตี "ไม่โต ไม่จ่าย" หมายความว่าอะไร?', 'a' => 'เราไม่การันตีอันดับ 1 เพราะไม่มีใครควบคุม Google ได้ (และแนะนำให้ระวังใครที่การันตี) แต่การันตี 2 อย่างที่คุณเปิดดูเองได้ใน Search Console: (1) งานเทคนิคผ่านใน 30 วัน — Core Web Vitals เขียว, Lighthouse mobile 90+, Schema ผ่าน Rich Results Test, หน้าเงิน index ครบ ไม่ผ่านแก้ฟรีจนผ่าน (2) หลังจากนั้นนับ 90 วัน ถ้า impressions ของคีย์เวิร์ดที่ตกลงกัน (20–50 คำ ไม่นับชื่อแบรนด์) ไม่เพิ่ม 50% เทียบ 28 วันก่อนเริ่ม และคำใน Top-20 ไม่เพิ่ม 5 คำ เรายกเว้นค่าบริการเดือนถัดไปจนถึงเป้า สูงสุด 3 เดือน เงื่อนไข: retainer ขั้นต่ำ 3 เดือน, ให้สิทธิ์ GSC และแก้เว็บ, ไม่มี manual penalty, ไม่เปลี่ยนโดเมนหรือลบหน้าใน scope, เว็บอายุต่ำกว่า 6 เดือน หรือ baseline ต่ำกว่า 200 หรือเกิน 100,000 impressions/28 วัน ตกลง KPI รายเคส ตัวตัดสินคือข้อมูล GSC ของคุณ ณ วันครบกำหนด' ),
    array( 'q' => 'GEO / AI Overview optimization คืออะไร ทำไมต้องสนใจ?', 'a' => 'GEO (Generative Engine Optimization) คือการทำให้ content ของคุณถูก AI อ้างอิงเวลา AI ตอบคำถาม เช่นใน Google AI Overview ตอนนี้หลาย query ผู้ใช้ได้คำตอบจาก AI ก่อนเห็นเว็บ 10 อันดับ ถ้าแบรนด์คุณไม่ถูกอ้างอิง ก็หายไปจากคำตอบนั้นเลย เราปรับเนื้อหาเป็นรายย่อหน้าและตรวจว่าหน้าใดถูกอ้างอิงสำหรับคีย์เวิร์ดที่ติดตาม' ),
    array( 'q' => 'ต้องทำเว็บใหม่ไหมถึงจะทำ SEO ได้?', 'a' => 'ไม่จำเป็น ส่วนใหญ่เราแก้บนเว็บเดิมได้ — WordPress, Next.js หรือ stack อื่น ถ้า audit แล้วพบว่าโครงสร้างเดิมเป็นคอขวดจริงๆ (เช่นแก้ความเร็วยังไงก็ไม่ผ่านเกณฑ์) เราจะเสนอทางเลือกพร้อมเหตุผล ซึ่งทีมเรารับพัฒนาเว็บ SEO-Ready เองอยู่แล้ว ตัดสินใจจากข้อมูล ไม่ใช่จากการอยากขายงานเพิ่ม' ),
    array( 'q' => 'รายงานที่ได้เป็นแบบไหน?', 'a' => 'เราเก็บอันดับคีย์เวิร์ดรายวันและรายงานผลเป็นรอบ รายงานสรุปอันดับ การอ้างอิงใน AI Overview งานที่ทำไปแล้ว และสิ่งที่จะทำต่อ โดยมีข้อมูลย้อนหลังตั้งแต่เริ่มงาน' ),
    array( 'q' => 'เว็บอยู่บน WordPress / Next.js / แพลตฟอร์มสำเร็จรูป ทำได้ไหม?', 'a' => 'ได้ เราทำงานกับ WordPress, Headless WordPress, Next.js และ Astro เป็นประจำ แพลตฟอร์มสำเร็จรูปบางตัวมีข้อจำกัดด้าน technical ที่แก้ไม่ได้ ซึ่งจะบอกตรงๆ ใน audit ว่าอะไรทำได้แค่ไหน' ),
    array( 'q' => 'เริ่มยังไง?', 'a' => 'เริ่มจากรับ SEO Audit ฟรี — ส่ง URL เว็บมาผ่านหน้า Contact เราตรวจ technical, content และโอกาสใน AI Overview แล้วนัดคุยผลแบบไม่มีข้อผูกมัด มีคำถามก่อนเริ่มก็ทักมาคุยได้เลย' ),
    array( 'q' => 'Hashbox ทำ SEO แบบสายขาวเท่านั้นใช่ไหม ต่างจากสายดำอย่างไร?', 'a' => 'ใช่ — เราทำตามแนวทางที่ Google เผยแพร่เท่านั้น: แก้โครงสร้างเว็บ ความเร็ว Schema และเนื้อหาที่ตอบคำถามจริง ส่วนสายดำใช้ backlink ซื้อ เนื้อหาปั่น หรือซ่อนข้อความ ซึ่งได้ผลระยะสั้นแล้วโดนลงโทษ ทุกงานของเรามีเกณฑ์ผ่านชัดเจน ตรวจย้อนได้ และทีมเก็บข้อมูลอันดับรายวันให้ตรวจย้อนหลังได้ รายละเอียด 6 สิ่งที่เราไม่ทำต่อให้ลูกค้าขอ อยู่ที่หน้า รับทำ SEO สายขาว (/services/seo/white-hat/)' ),
    array( 'q' => 'รับทำ Local SEO ในกรุงเทพให้ไหม?', 'a' => 'รับ — Local SEO Bangkok รวมอยู่ใน scope ได้: Google Business Profile ให้ครบทุก field, LocalBusiness schema, NAP ตรงกันทุกแพลตฟอร์ม, รีวิว และหน้าบริการที่ตอบ intent เฉพาะพื้นที่ เหมาะกับธุรกิจ B2B และบริการที่ลูกค้าค้นหาแบบระบุพื้นที่' ),
    array( 'q' => 'CRO และ tracking รวมอยู่ในบริการรับทำ SEO ไหม?', 'a' => 'รวม — บริการ Digital Marketing + CRO เดิมถูกรวมเข้ามาในงาน SEO แล้ว เพราะ traffic ที่ไม่กลายเป็น lead ไม่มีความหมาย เราตั้งค่า GA4 + Search Console + lead event ให้ครบ ดู heatmap บนหน้าเงิน และรัน CRO sprint รายเดือนเมื่อ traffic มากพอ' ),
    array( 'q' => 'Hashbox วัดผล SEO อย่างไร?', 'a' => 'รายงานแต่ละรอบสรุป 8 ตัวชี้วัด: อันดับคีย์เวิร์ด Top 3/10/30, impressions + clicks + CTR จาก Search Console, AI Overview citations, AI mentions ใน ChatGPT/Claude/Gemini/Perplexity, Core Web Vitals pass rate, หน้าที่ index แล้ว, lead จาก organic และ referring domains — ทั้งหมดจากระบบ track ของเราเองและข้อมูล Google โดยตรง' ),

);

$pains = array(
    array( 't' => 'จ่ายไปหลายเดือน ไม่รู้ว่าได้อะไร', 'd' => 'รายงานมาเดือนละครั้ง เป็นกราฟสวยๆ แต่ถามลึกๆ ว่าทำอะไรไปบ้าง ตอบไม่ได้' ),
    array( 't' => 'ได้แต่บทความ', 'd' => 'เว็บโหลดช้า โครงสร้างพัง Schema ไม่มี แต่ agency ส่งบทความมาเรื่อยๆ เพราะเป็นสิ่งเดียวที่ deliver ง่าย' ),
    array( 't' => 'วัดผลด้วยเครื่องมือเช่า', 'd' => 'ข้อมูลอันดับอยู่ใน SaaS ที่ agency เช่า พอเลิกจ้าง ข้อมูลย้อนหลังหายหมด' ),
    array( 't' => 'ไม่มีใครพูดถึง AI Overview', 'd' => 'ทั้งที่ query จำนวนมากตอนนี้ Google ตอบเองด้วย AI ก่อนแสดงผลลัพธ์ 10 ลิงก์' ),
);

$audit_items = array(
    array( 't' => 'Technical checklist', 'd' => 'สถานะ crawlability, indexability, redirect, canonical, sitemap, robots.txt พร้อมระบุจุดที่เป็นปัญหา' ),
    array( 't' => 'ผล Core Web Vitals', 'd' => 'LCP, INP, CLS ของหน้าสำคัญ เทียบกับเกณฑ์ของ Google' ),
    array( 't' => 'สถานะ Schema', 'd' => 'ตอนนี้มี type อะไรแล้ว และขาด type ไหนตามประเภทธุรกิจของคุณ' ),
    array( 't' => 'ช่องว่างด้าน content', 'd' => 'หน้าที่ควรมีแต่ยังไม่มี เทียบกับ search intent จริงของตลาด' ),
    array( 't' => 'โอกาสใน AI Overview', 'd' => 'คีย์เวิร์ดกลุ่มไหนของธุรกิจคุณที่ Google แสดง AI Overview แล้ว และตอนนี้ใครถูกอ้างอิงอยู่' ),
);

$compare = array(
    array( 'จุดเริ่มต้น', 'รับ brief แล้วเริ่มเขียนบทความ', 'Technical audit — แก้โครงสร้างก่อน' ),
    array( 'Technical depth', 'ส่งต่อให้ "ทีม dev ของลูกค้า"', 'ทำเอง — การันตี Lighthouse 95+ สำหรับเว็บที่เราพัฒนาเอง' ),
    array( 'Schema', 'Organization + LocalBusiness แล้วจบ', 'ครบ 8+ types ตาม content แต่ละประเภท' ),
    array( 'AI Overview / GEO', 'ไม่ทำ หรือยังไม่มีวิธีวัด', 'ปรับเนื้อหาเป็นรายย่อหน้าและติดตามการอ้างอิงใน AI Overview' ),
    array( 'เครื่องมือวัดผล', 'เช่า SaaS รายเดือน', 'ระบบ rank tracking + AI-citation ของเราเอง' ),
    array( 'รายงาน', 'PDF เดือนละครั้ง', 'สรุปผลเป็นรอบ พร้อมข้อมูลอันดับย้อนหลัง' ),
    array( 'การันตี', '"ติดหน้าแรก" (นิยามหลวม ไม่มีเงื่อนไข)', '"ไม่โต ไม่จ่าย" — วัดจาก Search Console ตามเงื่อนไขการันตี SEO' ),
    array( 'ราคา', 'แพ็กเกจตายตัว', 'เริ่มต้น 29,900 บาทต่อเดือน · quote จริงหลัง audit ฟรี' ),
);
?>

<section class="hb-hero">
    <div class="hb-hero__bg"></div>
    <div class="hb-hero__grid"></div>
    <div class="hb-container">
        <div class="hb-hero__inner">
            <nav class="hb-breadcrumb" aria-label="Breadcrumb">
                <ol class="hb-breadcrumb__list">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
                    <li><span class="hb-breadcrumb__sep">/</span></li>
                    <li><a href="<?php echo esc_url( $services_url ); ?>">Services</a></li>
                    <li><span class="hb-breadcrumb__sep">/</span></li>
                    <li aria-current="page">รับทำ SEO</li>
                </ol>
            </nav>
            <span class="hb-eyebrow">SEO Service · วัดผลด้วยข้อมูลจริง</span>
            <h1 class="hb-hero__title">รับทำ SEO สายเทคนิค<br><em>ติดตามอันดับ Google ทุกวัน</em></h1>
            <p class="hb-hero__sub">ทีม Hashbox เริ่มจากงานเทคนิคก่อน แล้วจึงพัฒนาเนื้อหา — ไม่ได้เริ่มจาก "เขียนบทความเดือนละ 4 ชิ้น" แต่แก้โครงสร้างเว็บให้ Google อ่านได้เร็วและเข้าใจถูกต้อง (Technical SEO, Core Web Vitals, Schema.org) แล้วต่อยอดด้วย content และ GEO เพื่อเพิ่มโอกาสทั้งบน Google และในคำตอบของ AI · ค่าบริการเริ่มต้น 29,900 บาทต่อเดือน เริ่มจาก SEO Audit ฟรี</p>
            <div class="hb-hero__actions">
                <a href="<?php echo esc_url( home_url( '/?service=seo#contact' ) ); ?>" class="hb-btn hb-btn--gradient hb-btn--lg">รับ SEO Audit ฟรี</a>
                <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="hb-btn hb-btn--outline hb-btn--lg">ดูผลงาน</a>
            </div>
            <p class="hb-body" style="margin-top:var(--hb-space-5);color:var(--hb-text-muted);"><a href="#guarantee" style="color:var(--hb-accent-emerald,#10B981);font-weight:600;text-decoration:none;">&#10003; การันตี "ไม่โต ไม่จ่าย"</a> — ดูวิธีนับระยะเวลา เกณฑ์วัดผลจาก Search Console ของคุณ และเงื่อนไขยกเว้นค่าบริการในส่วนการันตี SEO</p>
            <p class="hb-hero__sub" lang="en" style="margin-top:var(--hb-space-5);font-size:var(--hb-text-sm);">Read this page in English: <a href="<?php echo esc_url( home_url( '/en/seo/' ) ); ?>">Technical-first SEO agency in Bangkok</a></p>
        </div>
    </div>
</section>

<section class="hb-section hb-section--surface" id="answer">
    <div class="hb-container hb-container--md">
        <div class="hb-answer-box" style="padding:var(--hb-space-6);border-left:4px solid var(--hb-accent-blue,#2563EB);background:var(--hb-surface-2,#1E1E2A);border-radius:var(--hb-radius-md,8px);">
            <span class="hb-eyebrow" style="color:var(--hb-accent-blue-soft,#818CF8);">สรุปสั้นๆ</span>
            <p class="hb-lead" style="margin-top:var(--hb-space-3);font-weight:500;">
                <strong>บริการรับทำ SEO ของ Hashbox ครอบคลุมการปรับโครงสร้างเว็บไซต์ ความเร็ว Schema และเนื้อหา เพื่อให้ Google เข้าใจหน้าเว็บได้ดีขึ้นและเพิ่มโอกาสที่เนื้อหาจะได้รับการอ้างอิงใน AI Search · แบบสายขาว ตรวจย้อนได้ทุกขั้นตอน เริ่มต้น <?php echo esc_html( $price_from_txt ); ?></strong> — แก้โครงสร้างเว็บ ความเร็ว และ Schema ให้ Google อ่านได้ถูกต้องก่อน แล้วค่อยต่อยอดด้วย content เรา optimize 2 สนามพร้อมกัน: อันดับบน Google และการถูกอ้างอิงใน AI Overview (GEO) ทีมเก็บอันดับคีย์เวิร์ดรายวัน ติดตามการอ้างอิงใน AI Overview และสรุปผลให้ลูกค้าเป็นรอบ quote สุดท้ายออกตาม scope จริงหลัง SEO Audit ฟรี ไม่มีข้อผูกมัด
            </p>
        </div>
    </div>
</section>

<section class="hb-section">
    <div class="hb-container">
        <div class="hb-section__head">
            <span class="hb-eyebrow">ปัญหาที่เจอบ่อย</span>
            <h2 class="hb-h2">ทำไมการจ้างบริษัทรับทำ SEO ส่วนใหญ่ถึงน่าผิดหวัง</h2>
            <p class="hb-section__sub">ปัญหาหลักคือความไม่โปร่งใส: จ่ายรายเดือนแล้วได้รายงาน PDF หนึ่งฉบับ แต่ไม่รู้ว่า agency ทำอะไรไปบ้าง และตัวเลขมาจากไหน — ทั้งที่พฤติกรรมการค้นหาย้ายไปหา AI Overview มากขึ้นเรื่อยๆ</p>
        </div>
        <div class="hb-bento">
            <?php foreach ( $pains as $i => $p ) : ?>
                <div class="hb-bento__cell hb-bento__cell--c2">
                    <span class="hb-bento__label">0<?php echo (int) ( $i + 1 ); ?></span>
                    <h3 class="hb-h3"><?php echo esc_html( $p['t'] ); ?></h3>
                    <p class="hb-body"><?php echo esc_html( $p['d'] ); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="hb-lead" style="margin-top:var(--hb-space-6);text-align:center;">Hashbox ออกแบบบริการรับทำ SEO มาเพื่อแก้ทั้ง 4 ข้อนี้โดยตรง — ถ้ายังไม่แน่ใจว่า SEO ครอบคลุมอะไรบ้าง อ่านภาพรวมทั้งระบบก่อนที่ <a href="<?php echo esc_url( home_url( '/seo-thai-guide-2026/' ) ); ?>" style="color:var(--hb-accent-blue-soft,#818CF8);">SEO คืออะไร? คู่มือฉบับ 2026</a></p>
    </div>
</section>

<section class="hb-section hb-section--surface">
    <div class="hb-container">
        <div class="hb-section__head">
            <span class="hb-eyebrow">ขอบเขตบริการ</span>
            <h2 class="hb-h2">บริการรับทำ SEO ของเราครอบคลุมอะไรบ้าง</h2>
            <p class="hb-section__sub">ตั้งแต่ Technical SEO audit, Core Web Vitals, Schema markup, Content/On-page ไปจนถึง GEO/AI Overview optimization — เราเก็บอันดับคีย์เวิร์ดเป้าหมายรายวัน และตรวจว่าหน้าใดถูกอ้างอิงใน AI Overview</p>
        </div>
        <div class="hb-bento">
            <div class="hb-bento__cell hb-bento__cell--c2 hb-bento__cell--feature">
                <span class="hb-bento__label">01</span>
                <h3 class="hb-h3">Technical SEO Audit</h3>
                <p class="hb-body">ตรวจโครงสร้างเว็บทั้งหมด: crawlability, indexability, internal linking, redirect chain, canonical, sitemap, robots.txt ถ้าโครงสร้างพัง content ดีแค่ไหนก็ไปไม่ถึงหน้าแรก แนวทางที่เราใช้จริงอยู่ใน <a href="<?php echo esc_url( home_url( '/technical-seo-guide/' ) ); ?>">Technical SEO Guide</a></p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">02</span>
                <h3 class="hb-h3">Core Web Vitals</h3>
                <p class="hb-body">ความเร็วเว็บเป็น ranking factor และตัวตัดสิน conversion เป้าหมายคือ CWV เขียวทุกตัว (<a href="<?php echo esc_url( home_url( '/lcp-คืออะไร-วิธี-2026/' ) ); ?>">LCP</a>, INP, CLS) เว็บที่เราพัฒนาเองการันตี Lighthouse 95+ และ 100 เต็มในเคสที่ stack ของเราควบคุมได้ อ่านวิธีคิดได้ที่ <a href="<?php echo esc_url( home_url( '/core-web-vitals-thai-guide-2026/' ) ); ?>">คู่มือ Core Web Vitals</a></p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">03</span>
                <h3 class="hb-h3">Schema Markup</h3>
                <p class="hb-body">Schema.org คือภาษาที่ Google และ AI ใช้เข้าใจว่าเว็บคุณคือใคร ขายอะไร อยู่ที่ไหน เราติดตั้งครบ 8+ types ตามประเภทธุรกิจ ไม่ใช่แปะ Organization ตัวเดียวแล้วจบ ดูรายละเอียดใน <a href="<?php echo esc_url( home_url( '/schema-markup-thai-guide-2026/' ) ); ?>">คู่มือ Schema Markup สำหรับเว็บไทย</a></p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">04</span>
                <h3 class="hb-h3">Content &amp; On-page</h3>
                <p class="hb-body">วางโครงสร้าง content จาก search intent จริง: title, heading, internal link, answer-first structure ที่ทั้งคนอ่านรู้เรื่องและ AI ดึงไปตอบได้ เราไม่รับปั๊มบทความรายเดือนแบบไม่มีทิศทาง — ทุกหน้าต้องมีคีย์เวิร์ดเป้าหมายและเหตุผลว่าทำไมต้องมีหน้านั้น</p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">05</span>
                <h3 class="hb-h3">GEO / AI Overview Optimization</h3>
                <p class="hb-body">จุดที่เราต่างจากบริษัทรับทำ SEO ทั่วไปมากที่สุด: เรา optimize ระดับ passage เพื่อเพิ่มโอกาสที่ AI Overview จะอ้างอิงเนื้อหา และตรวจว่าโดเมนใดถูกอ้างอิงในคีย์เวิร์ดเป้าหมาย อ่านแนวคิดเต็มๆ ที่ <a href="<?php echo esc_url( home_url( '/geo-ai-search-optimization-2026/' ) ); ?>">GEO: AI Search Optimization 2026</a> · ขอบเขตงานเต็มดูที่บริการ<a href="<?php echo esc_url( home_url( '/services/ai-search/' ) ); ?>">รับทำ AI Search</a></p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">06</span>
                <h3 class="hb-h3">รายงานผล SEO แต่ละรอบ</h3>
                <p class="hb-body">ทีมเก็บอันดับคีย์เวิร์ดรายวัน รายงานแต่ละรอบสรุปอันดับและการอ้างอิงใน AI Overview ข้อมูลย้อนหลังเป็นของโปรเจกต์คุณ</p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">07</span>
                <h3 class="hb-h3">Local SEO Bangkok</h3>
                <p class="hb-body">ธุรกิจที่ลูกค้าค้นหาแบบ "ใกล้ฉัน" หรือระบุพื้นที่ — Google Business Profile, LocalBusiness schema, NAP ให้ตรงทุกแพลตฟอร์ม และหน้าบริการที่ตอบ intent เฉพาะพื้นที่ แนวทางอยู่ใน <a href="<?php echo esc_url( home_url( '/local-seo-bangkok-b2b-2026/' ) ); ?>">คู่มือ Local SEO สำหรับธุรกิจ B2B ในกรุงเทพ</a></p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">08</span>
                <h3 class="hb-h3">SEO Recovery — traffic ตกแล้วกู้กลับ</h3>
                <p class="hb-body">Traffic หายหลัง core update, ย้ายเว็บ หรือ redesign — ตรวจ indexation, redirect, CWV, backlink และ competitor gap แล้ววาง roadmap ว่าต้องแก้ technical หรือ content ก่อน เริ่มจาก <a href="<?php echo esc_url( home_url( '/seo-recovery-audit/' ) ); ?>">Technical SEO Audit ฟรี</a></p>
                <p class="hb-body">ถ้าอันดับยังมีแต่ conversion ต่ำ ให้ทีมตรวจ journey และ event tracking ด้วย <a href="<?php echo esc_url( home_url( '/cro-funnel-audit/' ) ); ?>">CRO Funnel Audit ฟรี</a></p>
            </div>
        </div>
    </div>
</section>

<section class="hb-section" id="cro">
    <div class="hb-container">
        <div class="hb-section__head">
            <span class="hb-eyebrow">CRO + Tracking</span>
            <h2 class="hb-h2">CRO และ Tracking: เปลี่ยน traffic จาก SEO ให้เป็น lead</h2>
            <p class="hb-section__sub">SEO พาคนเข้าเว็บ แต่ถ้า tracking ไม่ครบและหน้าไม่ convert ก็เสียของ — งาน CRO จึงรวมอยู่ใน retainer SEO ของเรา ไม่ต้องจ้างแยก (บริการ Digital Marketing + CRO เดิมรวมมาอยู่ที่นี่)</p>
        </div>
        <div class="hb-bento">
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">01</span>
                <h3 class="hb-h3">GA4 + Search Console + Server-side tracking</h3>
                <p class="hb-body">ตั้งค่า lead event ให้ครบทุกช่องทาง — form, LINE, โทร, อีเมล — และเชื่อม GA4 กับ GSC ให้เห็นว่าคีย์เวิร์ดไหนกลายเป็น lead จริง ไม่ใช่แค่ traffic</p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">02</span>
                <h3 class="hb-h3">Heatmap + Session recording</h3>
                <p class="hb-body">ดูพฤติกรรมจริงบนหน้าเงินด้วย Microsoft Clarity — จุดที่คนเลื่อนผ่าน จุดที่กดแล้วไม่เกิดอะไร แล้วแก้ที่ต้นเหตุ</p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">03</span>
                <h3 class="hb-h3">A/B test และ CRO Sprint รายเดือน</h3>
                <p class="hb-body">ทดสอบ headline, offer, form และ CTA ทีละสมมติฐาน เมื่อ traffic มากพอ ถ้ายังน้อย ใช้ heuristic review + tracking readiness ก่อน อ่านแนวทางใน <a href="<?php echo esc_url( home_url( '/cro-conversion-rate-optimization-thai-2026/' ) ); ?>">คู่มือ CRO สำหรับเว็บไทย</a></p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">04</span>
                <h3 class="hb-h3">แดชบอร์ดวัดผล SEO</h3>
                <p class="hb-body">แดชบอร์ดรวมอันดับคีย์เวิร์ด การอ้างอิงใน AI Overview จำนวนผู้เข้าเว็บ และจำนวนผู้ติดต่อ</p>
            </div>
        </div>
    </div>
</section>

<section class="hb-section">
    <div class="hb-container hb-container--md">
        <div class="hb-section__head">
            <span class="hb-eyebrow">เริ่มจากตรงนี้</span>
            <h2 class="hb-h2">อะไรอยู่ใน SEO Audit ฟรี</h2>
            <p class="hb-section__sub">ไม่ใช่รายงาน automated ที่กดปุ่มจากเครื่องมือแล้วส่งต่อ แต่เป็นการตรวจจริงแล้วสรุปเป็นเอกสารที่เอาไปใช้ต่อได้ทันที ไม่ว่าสุดท้ายจะจ้างเราหรือไม่ก็ตาม</p>
        </div>
        <ul style="list-style:none;margin:0;padding:var(--hb-space-6);border:1px solid var(--hb-border);border-radius:var(--hb-radius-md,8px);background:var(--hb-surface-1,#18181B);display:grid;gap:var(--hb-space-4);">
            <?php foreach ( $audit_items as $item ) : ?>
                <li style="display:flex;gap:var(--hb-space-3);align-items:flex-start;">
                    <span aria-hidden="true" style="color:var(--hb-accent-emerald,#10B981);font-weight:700;line-height:var(--hb-leading-normal);">&#10003;</span>
                    <p class="hb-body" style="margin:0;"><strong><?php echo esc_html( $item['t'] ); ?></strong> — <?php echo esc_html( $item['d'] ); ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="hb-body" style="margin-top:var(--hb-space-4);color:var(--hb-text-muted);">ทั้งหมดเรียงตาม impact — คุณเห็นเองว่าอะไรควรแก้ก่อน และไม่มีข้อผูกมัดว่าต้องจ้างต่อ</p>
        <p style="margin-top:var(--hb-space-5);"><a href="<?php echo esc_url( home_url( '/?service=seo#contact' ) ); ?>" class="hb-btn hb-btn--gradient">รับ SEO Audit ฟรี &rarr;</a></p>
    </div>
</section>

<section class="hb-section hb-section--surface">
    <div class="hb-container hb-container--md">
        <div class="hb-section__head">
            <span class="hb-eyebrow">ความต่าง</span>
            <h2 class="hb-h2">ทำไม Hashbox ต่างจาก SEO agency ทั่วไป</h2>
            <p class="hb-section__sub">สรุปได้ 3 ข้อ: เราเป็นสาย technical ที่สร้างเว็บ Lighthouse 95+ เองได้จริง · เราทำ GEO/AI Overview ควบคู่กับ SEO ปกติ · และเราเก็บอันดับคีย์เวิร์ดรายวันด้วยระบบของเราเอง — เทียบกับบริษัทรับทำ SEO รายอื่นด้วยเกณฑ์เดียวกันได้ใน <a href="<?php echo esc_url( home_url( '/บริษัทรับทำ-seo-ไทย-2026/' ) ); ?>">10 บริษัทรับทำ SEO ในไทย 2026 — จัดอันดับจาก 7 เกณฑ์ที่ตรวจได้</a></p>
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:var(--hb-text-sm);min-width:560px;">
                <thead>
                    <tr>
                        <th scope="col" style="text-align:left;padding:var(--hb-space-3) var(--hb-space-4);border-bottom:1px solid var(--hb-border);color:var(--hb-text-muted);font-weight:600;">หัวข้อ</th>
                        <th scope="col" style="text-align:left;padding:var(--hb-space-3) var(--hb-space-4);border-bottom:1px solid var(--hb-border);color:var(--hb-text-muted);font-weight:600;">Agency ทั่วไป</th>
                        <th scope="col" style="text-align:left;padding:var(--hb-space-3) var(--hb-space-4);border-bottom:1px solid var(--hb-border);color:var(--hb-accent-blue-soft,#818CF8);font-weight:600;">Hashbox</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $compare as $row ) : ?>
                        <tr>
                            <th scope="row" style="text-align:left;padding:var(--hb-space-3) var(--hb-space-4);border-bottom:1px solid var(--hb-border);font-weight:600;color:var(--hb-text);"><?php echo esc_html( $row[0] ); ?></th>
                            <td style="padding:var(--hb-space-3) var(--hb-space-4);border-bottom:1px solid var(--hb-border);color:var(--hb-text-muted);"><?php echo esc_html( $row[1] ); ?></td>
                            <td style="padding:var(--hb-space-3) var(--hb-space-4);border-bottom:1px solid var(--hb-border);color:var(--hb-text);"><?php echo esc_html( $row[2] ); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="hb-body" style="margin-top:var(--hb-space-5);color:var(--hb-text-muted);">จุดที่อยากขยายความคือเรื่องระบบวัดผล: agency ส่วนใหญ่เช่าเครื่องมือ SaaS แล้ว export รายงานให้ลูกค้า แต่ Hashbox สร้าง data pipeline ของตัวเอง เก็บอันดับคีย์เวิร์ดทุกวัน และติดตามการอ้างอิงใน AI Overview ข้อมูลดิบเก็บถาวร — เราจึงตอบได้เสมอว่า "อันดับขยับเพราะอะไร ตั้งแต่วันไหน" ด้วยหลักฐาน ไม่ใช่ความรู้สึก และทั้งหมดนี้ทำแบบสายขาวเท่านั้น — ลิสต์ 6 สิ่งที่เราไม่ทำต่อให้ลูกค้าขอ อยู่ที่หน้า<a href="<?php echo esc_url( home_url( '/services/seo/white-hat/' ) ); ?>" style="color:var(--hb-accent-blue-soft,#818CF8);">รับทำ SEO สายขาว</a></p>
    </div>
</section>

<section class="hb-section hb-section--surface" id="measure">
    <div class="hb-container">
        <div class="hb-section__head">
            <span class="hb-eyebrow">วิธีวัดผล</span>
            <h2 class="hb-h2">Hashbox วัดผลการรับทำ SEO อย่างไร — 8 ตัวชี้วัดในรายงาน</h2>
            <p class="hb-section__sub">รับทำ SEO สายขาว หมายถึงทุกขั้นตอนตรวจย้อนได้และวัดด้วยตัวเลขเดียวกับที่ Google ให้ — ไม่มี backlink ซื้อ ไม่มี content ปั่น ไม่มีตัวเลขที่อธิบายที่มาไม่ได้</p>
        </div>
        <div class="hb-bento">
            <?php
            $hb_kpis = array(
                array( 'อันดับคีย์เวิร์ด', 'จำนวนคำใน Top 3 / Top 10 / Top 30 เทียบรายวัน ไม่ใช่ค่าเฉลี่ยรายเดือน' ),
                array( 'Impressions + Clicks + CTR', 'จาก Google Search Console — เห็นว่าอันดับที่ขึ้นกลายเป็นคนเข้าจริงหรือไม่' ),
                array( 'AI Overview citations', 'คีย์เวิร์ดไหน Google แสดง AI Overview และหน้าไหนของคุณถูกอ้างอิง' ),
                array( 'AI mentions', 'ChatGPT · Claude · Gemini · Perplexity เอ่ยถึงแบรนด์คุณกี่ครั้งจากชุดคำถามเดียวกัน' ),
                array( 'Core Web Vitals pass rate', 'สัดส่วน URL ที่ LCP / INP / CLS เขียว จาก field data จริง' ),
                array( 'หน้าที่ index แล้ว', 'Indexed vs discovered — หน้าเงินทุกหน้าต้องอยู่ใน index' ),
                array( 'Lead จาก organic', 'form · LINE · โทร ที่มาจาก search และ AI search แยกจากช่องทางอื่น' ),
                array( 'Referring domains', 'จำนวนโดเมนที่ลิงก์มา — เพดานจริงของทุกคีย์เวิร์ดที่แข่งสูง' ),
            );
            foreach ( $hb_kpis as $hb_i => $hb_k ) :
            ?>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label"><?php echo esc_html( str_pad( (string) ( $hb_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
                <h3 class="hb-h3"><?php echo esc_html( $hb_k[0] ); ?></h3>
                <p class="hb-body"><?php echo esc_html( $hb_k[1] ); ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="hb-section" id="pricing">
    <div class="hb-container">
        <div class="hb-section__head">
            <span class="hb-eyebrow">ราคา</span>
            <h2 class="hb-h2">ราคารับทำ SEO เริ่มต้น <?php echo esc_html( $price_from_txt ); ?></h2>
            <p class="hb-section__sub">งาน SEO ต่อเนื่องของ Hashbox เริ่มต้นที่ <?php echo esc_html( $price_from_txt ); ?> ครอบคลุมงานด้าน Technical SEO, Core Web Vitals, Schema, Content/On-page และ GEO/AI Overview · เราไม่ขายแพ็กเกจตายตัว — quote สุดท้ายออกหลัง SEO Audit ฟรี ตาม scope จริงของเว็บคุณ</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:var(--hb-space-4);">
            <div class="hb-tier hb-tier--featured">
                <span class="hb-tier__ribbon">ราคาเริ่มต้น</span>
                <span class="hb-tier__name">SEO ต่อเนื่อง</span>
                <div class="hb-tier__price"><?php echo esc_html( number_format( $price_from ) ); ?><span class="hb-tier__price-unit">บาทต่อเดือน</span></div>
                <p class="hb-caption">ครอบคลุมงานทั้ง 6 ด้านด้านบน ตาม scope ที่ตกลงกันหลัง audit</p>
                <ul class="hb-tier__features">
                    <li>Technical SEO — crawlability, indexability, redirect, canonical, sitemap</li>
                    <li>Core Web Vitals — LCP, INP, CLS ตามเกณฑ์ของ Google</li>
                    <li>Schema Markup ครบ 8+ types ตามประเภทธุรกิจ</li>
                    <li>Content &amp; On-page วางจาก search intent จริง</li>
                    <li>GEO / AI Overview optimization ระดับ passage</li>
                    <li>เก็บอันดับคีย์เวิร์ดรายวันและติดตามการอ้างอิงใน AI Overview</li>
                </ul>
                <a href="<?php echo esc_url( home_url( '/?service=seo#contact' ) ); ?>" class="hb-btn hb-btn--gradient" style="margin-top:auto;">ขอใบเสนอราคา SEO</a>
            </div>
            <div class="hb-card">
                <h3 class="hb-card__title">อะไรทำให้ราคาขยับจากจุดเริ่มต้น</h3>
                <p class="hb-body" style="margin:0;"><strong>จำนวนหน้าและขนาดเว็บ</strong> — เว็บเล็กกับเว็บที่มีหลายร้อยหน้าใช้แรงต่อเดือนไม่เท่ากัน</p>
                <p class="hb-body" style="margin:0;"><strong>สภาพ technical ปัจจุบัน</strong> — ถ้า Core Web Vitals ตกและ Schema ยังไม่มีเลย เดือนแรกๆ จะหนักไปทางแก้โครงสร้างก่อน</p>
                <p class="hb-body" style="margin:0;"><strong>ความยากของคีย์เวิร์ดและคู่แข่ง</strong> — คีย์เวิร์ดที่แข่งสูงมากต้องใช้เวลาสะสม authority ซึ่งเราบอกตรงๆ ตั้งแต่ audit</p>
                <p class="hb-body" style="margin:0;"><strong>ต้องรื้อฐานเว็บด้วยไหม</strong> — ส่วนใหญ่แก้บนเว็บเดิมได้ ถ้า audit พบว่าโครงสร้างเดิมเป็นคอขวดจริง เราจะเสนอทางเลือกพร้อมเหตุผล ซึ่งเป็นคนละงานกับ<a href="<?php echo esc_url( home_url( '/services/website-development/' ) ); ?>">บริการทำเว็บไซต์</a></p>
            </div>
        </div>
        <p class="hb-body" style="margin-top:var(--hb-space-6);color:var(--hb-text-muted);"><?php echo esc_html( $price_from_txt ); ?> คือจุดเริ่มต้น ไม่ใช่ราคาเหมาทุกเว็บ — เราเสนอราคาตามงานที่จำเป็นจริงหลัง SEO Audit ฟรี และคุณเห็นทั้งปัญหาและ scope ก่อนตัดสินใจว่าจะจ้างต่อหรือไม่ · ราคาไม่รวม VAT 7%</p>
    </div>
</section>

<section class="hb-section" id="deliverables">
    <div class="hb-container">
        <div class="hb-section__head">
            <h2 class="hb-h2">ก่อนเริ่มงาน เราต้องตกลงสิ่งส่งมอบอะไรบ้าง</h2>
            <p class="hb-section__sub">เริ่มจากหน้าและปัญหาที่มีผลกับธุรกิจ แล้วกำหนดว่าในรอบงานนี้จะตรวจ แก้ หรือเขียนอะไร ใครเป็นผู้รับผิดชอบ และใช้หลักฐานใดตรวจผล เพื่อให้ทั้งทีมของคุณและทีม Hashbox ใช้ขอบเขตงานเดียวกัน</p>
        </div>
        <h3 class="hb-h3">หัวข้อที่ใช้คุยก่อนเสนอราคา</h3>
        <ul class="hb-body" style="display:grid;gap:var(--hb-space-3);list-style:disc;padding-left:var(--hb-space-6);margin-block:var(--hb-space-4) var(--hb-space-6);">
            <li>หน้าบริการและกลุ่มคำค้นที่ต้องการเพิ่มโอกาสการติดต่อ</li>
            <li>ปัญหาโครงสร้างหรือเนื้อหาที่ต้องแก้ก่อน และสิทธิ์เข้าถึงที่จำเป็น</li>
            <li>หน้าเดิมที่ควรปรับและบทใหม่ที่เพิ่มประโยชน์จากสิ่งที่มีอยู่แล้ว</li>
            <li>วิธีตรวจว่าแบบฟอร์มและช่องทางติดต่อเก็บผลได้ถูกต้อง</li>
            <li>คำถาม AI Search ที่สัมพันธ์กับบริการ พร้อมรอบตรวจและข้อจำกัดข้อมูล</li>
            <li>วิธีสรุปงานที่ทำแล้ว ผลที่อ่านได้ และสิ่งที่จะทำต่อ</li>
        </ul>
        <p class="hb-body">อ่าน<a href="<?php echo esc_url( home_url( '/ค่าจ้าง-seo-2026/' ) ); ?>">วิธีเทียบค่าจ้าง SEO และขอบเขตงาน</a> เพื่อเตรียมคำถามก่อนเริ่ม audit</p>
    </div>
</section>

<section class="hb-section hb-section--surface" id="ai-search-evidence">
    <div class="hb-container">
        <div class="hb-section__head">
            <h2 class="hb-h2">อ่านผล AI Search ให้ครบก่อนตัดสินใจ</h2>
            <p class="hb-section__sub">ชื่อ Hashbox หรือแบรนด์ของคุณที่ปรากฏในคำตอบ กับลิงก์ที่ AI ใช้อ้างอิงเป็นคนละผลลัพธ์ และยังต้องอ่านบริบทเพิ่มว่าคำตอบแนะนำแบรนด์เป็นผู้ให้บริการหรือเพียงใช้ข้อมูลจากบทความ</p>
        </div>
        <p class="hb-body">เมื่อดูรายงาน ให้ตรวจคำถาม วันที่ แพลตฟอร์ม และจำนวนคำตอบที่ใช้ได้ร่วมกัน การทดสอบที่ตอบ error ยังไม่มีผลให้ตัดสิน ส่วนคำถามที่ใส่ชื่อแบรนด์อยู่แล้วควรแสดงแยกจากคำถามของคนที่กำลังมองหาผู้ให้บริการ</p>
        <div class="hb-card" style="margin-block:var(--hb-space-6);">
            <h3 class="hb-h3">ตัวอย่างจริง: ได้ citation แต่ยังไม่ได้รับการแนะนำ</h3>
            <p class="hb-body">วันที่ <time datetime="2026-09-15">15 กันยายน 2026</time> Hashbox Signal เก็บคำตอบจากโมเดล OpenAI ผ่าน API สำหรับคำถาม <span lang="en">“Who are the top AI consulting firms in Thailand?”</span></p>
            <p class="hb-body">คำตอบอ้าง<a href="<?php echo esc_url( home_url( '/en/ai-consulting-companies-thailand-2026/' ) ); ?>">บทเทียบบริษัท AI ของ Hashbox</a> ประกอบรายชื่อบริษัทอื่น แต่ไม่ได้เสนอ Hashbox เป็นผู้ให้บริการในรายชื่อนั้น จึงนับเป็น <strong>citation</strong> ในตัวอย่างนี้ และยังไม่นับเป็น <strong>brand recommendation</strong></p>
            <p class="hb-caption">ตัวอย่างนี้ใช้แสดงวิธีอ่านรายงาน เป็นผลทดสอบผ่าน API ไม่ใช่ประวัติสนทนาของลูกค้า และไม่ใช่หลักฐานผลสำเร็จของบริการ SEO ให้ลูกค้า ผลแต่ละรอบอาจต่างกันตามคำถาม โมเดล และวันที่ตรวจ</p>
        </div>
        <p class="hb-body">ดูขอบเขตบริการ<a href="<?php echo esc_url( home_url( '/services/ai-search/' ) ); ?>">รับทำ AI Search</a> และตกลงคำถามเป้าหมายก่อนเริ่มวัดผล</p>
    </div>
</section>

<section class="hb-section" id="guarantee">
    <div class="hb-container">
        <div class="hb-section__head">
            <span class="hb-eyebrow">การันตี</span>
            <h2 class="hb-h2">การันตี "ไม่โต ไม่จ่าย" วัดผลอย่างไร</h2>
            <p class="hb-section__sub">ตัวอย่างผลงานด้านอันดับและประสิทธิภาพเว็บ: <a href="<?php echo esc_url( home_url( '/work/rank-project/#proof' ) ); ?>">Rank Project</a> (20+ keyword หน้าแรกใน 90 วัน) · <a href="<?php echo esc_url( home_url( '/work/nexus-corp/#proof' ) ); ?>">Nexus Corp</a> (Lighthouse 90+ ทุก URL) — เราไม่การันตีอันดับ 1 เพราะไม่มีใครควบคุม Google ได้ — เกณฑ์การันตีแบ่งเป็นงานเทคนิคภายใน 30 วัน และการเติบโตที่วัดจาก Search Console เมื่อครบ 90 วันหลังงานเทคนิคผ่าน</p>
        </div>
        <div class="hb-bento">
            <div class="hb-bento__cell hb-bento__cell--c2 hb-bento__cell--feature">
                <span class="hb-bento__label">ชั้นที่ 1 · 30 วัน</span>
                <h3 class="hb-h3">งานเทคนิคผ่าน — ไม่ผ่าน แก้ฟรีจนผ่าน</h3>
                <p class="hb-body">Core Web Vitals เขียวทุก URL ใน scope · Lighthouse mobile 90+ (95+ ถ้าเราสร้างเว็บ) · Schema ผ่าน Rich Results Test · หน้าเงินทุกหน้าอยู่ใน index — ตรวจได้เองด้วย PageSpeed Insights, Rich Results Test และ Search Console</p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2 hb-bento__cell--feature">
                <span class="hb-bento__label">ชั้นที่ 2 · 90 วัน</span>
                <h3 class="hb-h3">Impressions เพิ่ม 50% หรือคำใน Top-20 เพิ่ม 5 คำ</h3>
                <p class="hb-body">นับ 90 วันหลังชั้นที่ 1 ผ่าน: impressions ของคีย์เวิร์ดที่ตกลงกัน (20–50 คำ ไม่นับชื่อแบรนด์) เพิ่ม ≥ 50% เทียบ 28 วันก่อนเริ่ม <strong>หรือ</strong> คำใน Top-20 เพิ่ม ≥ 5 คำ — ถึงอย่างใดอย่างหนึ่ง ถ้าพลาดทั้งสองเกณฑ์ ยกเว้นค่าบริการเดือนถัดไปจนถึงเป้า สูงสุด 3 เดือน</p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">ทำไมเชื่อได้</span>
                <p class="hb-body">&#10003; วัดจากตัวเลขของ Google ในบัญชีของคุณ — ไม่ใช่รายงานที่เราทำเอง<br>&#10003; ตรวจอันดับคีย์เวิร์ดย้อนหลังจากข้อมูลที่ทีมเก็บรายวัน<br>&#10003; หากพลาดทั้งสองเกณฑ์ ยกเว้นค่าบริการเดือนถัดไปจนถึงเป้า สูงสุด 3 เดือน</p>
            </div>
            <div class="hb-bento__cell hb-bento__cell--c2">
                <span class="hb-bento__label">เงื่อนไข</span>
                <p class="hb-body" style="font-size:var(--hb-text-sm);">retainer ขั้นต่ำ 3 เดือน · ให้สิทธิ์ Search Console และแก้เว็บ (หรือให้เราแก้) · คีย์เวิร์ดตกลงร่วมกันหลัง audit · ยกเว้นเว็บที่มี manual penalty, เปลี่ยนโดเมน/ลบหน้าใน scope ระหว่างทาง · เว็บอายุต่ำกว่า 6 เดือน หรือ baseline ต่ำกว่า 200 หรือเกิน 100,000 impressions/28 วัน ตกลง KPI รายเคส · ตัวตัดสิน = ข้อมูล Search Console ของคุณ ณ วันครบกำหนด · <a href="<?php echo esc_url( home_url( '/services/seo/guarantee-terms/' ) ); ?>">อ่านเงื่อนไขฉบับเต็ม (นิยาม วิธีนับ ข้อยกเว้น)</a></p>
            </div>
        </div>
    </div>
</section>

<section class="hb-section hb-section--surface">
    <div class="hb-container">
        <div class="hb-section__head">
            <span class="hb-eyebrow">ผลลัพธ์</span>
            <h2 class="hb-h2">ผลลัพธ์ที่เกิดขึ้นจริง</h2>
            <p class="hb-section__sub">ลำดับของงานคือหัวใจ: แก้โครงสร้างและความเร็วก่อนเสมอ แล้วค่อยต่อยอดด้วย content — Google จึงไม่ต้องเสียเวลางมกับเว็บที่อ่านยาก</p>
        </div>
        <div class="hb-stats__grid hb-stats__grid--divided">
            <div class="hb-stat">
                <span class="hb-stat__value hb-stat__value--gradient">+540<span class="hb-stat__unit">%</span></span>
                <p class="hb-stat__label">Users</p>
                <p class="hb-stat__caption">เคส Nexus Corp</p>
            </div>
            <div class="hb-stat">
                <span class="hb-stat__value hb-stat__value--gradient">+2,200<span class="hb-stat__unit">%</span></span>
                <p class="hb-stat__label">Impressions</p>
                <p class="hb-stat__caption">เคส Rank Project</p>
            </div>
            <div class="hb-stat">
                <span class="hb-stat__value">20+<span class="hb-stat__unit">คำค้น</span></span>
                <p class="hb-stat__label">คำค้นที่ไม่รวมชื่อแบรนด์ อยู่บนหน้าแรก Google ใน 90 วันแรก</p>
                <p class="hb-stat__caption"><a href="<?php echo esc_url( home_url( '/work/rank-project/#proof' ) ); ?>">เคส Rank Project</a></p>
            </div>
        </div>
        <p style="margin-top:var(--hb-space-5);"><a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="hb-btn hb-btn--outline hb-seo-case-list-link">ดูรายละเอียดแต่ละเคส — Nexus Corp, Rank Project, Benjanard Studio &rarr;</a></p>
    </div>
</section>

<section class="hb-section">
    <div class="hb-container hb-container--md">
        <div style="padding:var(--hb-space-6);border:1px solid var(--hb-border);border-radius:var(--hb-radius-md,8px);background:var(--hb-surface-2,#1E1E2A);">
            <span class="hb-eyebrow">ดูแลโดย</span>
            <p class="hb-lead" style="margin-top:var(--hb-space-3);"><strong><?php echo esc_html( $author_name ); ?></strong> · <?php echo esc_html( $author_role ); ?></p>
            <p class="hb-body" style="color:var(--hb-text-muted);margin-top:var(--hb-space-2);"><?php echo esc_html( $author_bio ); ?></p>
            <p class="hb-body" style="margin-top:var(--hb-space-3);"><a href="<?php echo esc_url( $author_linkedin ); ?>" rel="noopener" target="_blank">LinkedIn &rarr;</a></p>
        </div>
    </div>
</section>

<section class="hb-section hb-section--surface">
    <div class="hb-container hb-container--md">
        <div class="hb-section__head">
            <span class="hb-eyebrow">FAQ</span>
            <h2 class="hb-h2">คำถามที่พบบ่อยเรื่องรับทำ SEO</h2>
        </div>
        <div class="hb-accordion">
            <?php foreach ( $faqs as $i => $f ) : ?>
                <details class="hb-accordion__item" <?php echo 0 === $i ? 'open' : ''; ?>>
                    <summary class="hb-accordion__trigger"><?php echo esc_html( $f['q'] ); ?></summary>
                    <div class="hb-accordion__content"><p><?php echo esc_html( $f['a'] ); ?></p></div>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="hb-section">
    <div class="hb-container hb-container--md" style="text-align:center;">
        <h2 class="hb-h2">พร้อมเริ่มไหม?</h2>
        <p class="hb-lead" style="margin: var(--hb-space-4) auto var(--hb-space-6);">ส่ง URL เว็บมา เราตรวจ technical, content และโอกาสใน AI Overview แล้วนัดคุยผลแบบไม่มีข้อผูกมัด</p>
        <div class="hb-hero__actions" style="justify-content:center;">
            <a href="<?php echo esc_url( home_url( '/?service=seo#contact' ) ); ?>" class="hb-btn hb-btn--gradient hb-btn--lg">รับ SEO Audit ฟรี</a>
            <a href="<?php echo esc_url( home_url( '/work/' ) ); ?>" class="hb-btn hb-btn--outline hb-btn--lg">ดูผลงานที่ผ่านมา</a>
        </div>
    </div>
</section>

<?php
// Published entry price. Single tier on purpose — 29,900 บาทต่อเดือน is the only
// figure we publish; everything above it is quoted per scope after the audit.
$seo_offer = array(
    '@type'              => 'Offer',
    'name'               => 'บริการรับทำ SEO ต่อเนื่อง (รายเดือน)',
    'price'              => (string) $price_from,
    'priceCurrency'      => 'THB',
    'priceSpecification' => array(
        '@type'         => 'UnitPriceSpecification',
        // minPrice is what makes this an "from / เริ่มต้น" price rather than a
        // flat rate. schema.org Offer.price alone has no starting-from meaning,
        // and every visible string on this page says เริ่มต้น.
        'minPrice'      => (string) $price_from,
        'price'         => (string) $price_from,
        'priceCurrency' => 'THB',
        'unitCode'      => 'MON',
        'unitText'      => 'เดือน',
    ),
    'description'        => 'ราคาเริ่มต้นต่อเดือนสำหรับงาน SEO ต่อเนื่อง ครอบคลุมงานด้าน Technical SEO, Core Web Vitals, Schema Markup, Content/On-page และ GEO/AI Overview optimization พร้อมข้อมูลอันดับที่เก็บรายวันและผลติดตามการอ้างอิงใน AI Overview ขอบเขตงานจริงและราคาสุดท้ายกำหนดตาม scope หลัง SEO Audit ฟรี',
    // ไม่รวม VAT เหมือนทุกหน้าบริการ (page-ai-consulting.php:428, page-wordpress-website.php)
    'valueAddedTaxIncluded' => false,
    'availability'       => 'https://schema.org/InStock',
    'areaServed'         => 'TH',
    'url'                => $page_url . '#pricing',
);
hashbox_jsonld( array(
    '@context'         => 'https://schema.org',
    '@type'            => 'Service',
    '@id'              => $page_url . '#service',
    'name'             => 'บริการรับทำ SEO',
    'serviceType'      => 'Search Engine Optimization',
    'description'      => $desc,
    'url'              => $page_url,
    'inLanguage'       => 'th',
    'provider'         => array( '@id' => home_url( '/#organization' ) ),
    'areaServed'       => array( '@type' => 'Country', 'name' => 'Thailand' ),
    'offers'           => $seo_offer,
    'hasOfferCatalog'  => array(
        '@type'           => 'OfferCatalog',
        'name'            => 'ราคาบริการรับทำ SEO',
        'itemListElement' => array( $seo_offer ),
    ),
    'availableChannel' => array(
        '@type'             => 'ServiceChannel',
        'serviceUrl'        => home_url( '/?service=seo#contact' ),
        'availableLanguage' => array( 'th', 'en' ),
    ),
) );
hashbox_jsonld( array(
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => array(
        array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => home_url( '/' ) ),
        array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => $services_url ),
        array( '@type' => 'ListItem', 'position' => 3, 'name' => 'รับทำ SEO', 'item' => $page_url ),
    ),
) );
$faq_entities = array();
foreach ( $faqs as $f ) {
    $faq_entities[] = array( '@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f['a'] ) );
}
hashbox_jsonld( array(
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    '@id'        => $page_url . '#faq',
    'inLanguage' => 'th',
    'mainEntity' => $faq_entities,
) );

get_footer();
