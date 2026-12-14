<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Page
{
    public static function getPage(string $id): ?array
    {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM pages WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $page = $stmt->fetch();
        
        if ($page) {
            // Unserialize extra content JSON into arrays
            $page['extra'] = json_decode($page['extra_content'] ?? '{}', true) ?: [];
        }
        
        return $page ?: null;
    }

    public static function getHomeConfig(): array
    {
        return self::getPage('home') ?? [
            'badge' => 'Vehicle | Wraps | Signage',
            'title' => "Brands that are\nimpossible\nto miss.",
            'description' => "Sydney's leading specialists in high-impact commercial signage, custom vehicle wraps, and precision digital printing. Designed, fabricated, and installed locally in Sydney & Riverwood.",
            'seo_title' => 'Signage & Vehicle Wraps Sydney | PrintSignWrap',
            'seo_desc' => "Sydney's premier signage, car wraps & commercial printing experts. Shopfront 3D signs, fleet wraps & fast turnaround in Sydney & Riverwood.",
            'seo_keywords' => 'signage sydney, vehicle wraps sydney, car wrap sydney, 3d letters sydney, digital printing sydney',
            'extra' => [
                'heroBtnQuoteText' => 'Get a free quote',
                'heroBtnWorkText' => 'View our work',
                'statClients' => '2,400+',
                'statYears' => '12',
                'statTurnaround' => '< 24h',
                'showcaseTitle' => 'Featured Work & Recent Projects',
                'showcaseDesc' => 'Take a look at some of our recent vehicle wraps, commercial shopfronts, and dimensional 3D signage delivered across Sydney.',
                'sliderInterval' => '5',
                'promoActive' => '1',
                'promoBadge' => 'Special Offer',
                'promoTitle' => 'Claim 10% Off Shopfront Signage',
                'promoDesc' => 'Get professional design and installation on all shopfront signs and fleet vehicle wraps this month. Free mockup included.',
                'promoBtnText' => 'Claim Offer Now',
                'promoBtnUrl' => 'contact?subject=Claim Special Promotion',
                'promoImage' => 'public/assets/images/fav_shopfront.png'
            ]
        ];
    }

    public static function getAboutConfig(): array
    {
        return self::getPage('about') ?? [
            'badge' => 'About The Studio',
            'title' => 'A signage studio that treats every job like a brand launch.',
            'description' => 'PrintSignWrap is a complete printing and signage solution company based in Sydney, Australia. As a proud sister company of hscreations (with branches in Sydney and Riverwood), we deliver premium design, offset printing, large-format production, and expert installation services.',
            'seo_title' => 'About PrintSignWrap Sydney | Certified Sign Writers & Wrap Specialists',
            'seo_desc' => 'Meet PrintSignWrap Sydney. Complete commercial signage, vehicle wrapping, and digital printing specialists based in Sydney & Riverwood.',
            'seo_keywords' => 'about printsignwrap, signage company sydney, vehicle wrap company sydney, sign writers sydney',
            'extra' => [
                'heroP1' => 'PrintSignWrap is a complete printing and signage solution company based in Sydney, Australia. As a proud sister company of hscreations (with branches in Sydney and Riverwood), we deliver premium design, offset printing, large-format production, and expert installation services.',
                'heroP2' => 'We don\'t run an online store. Every project starts with a quick inquiry, a real conversation and a fixed quote.',
                'heroBtnText' => 'Start a project'
            ]
        ];
    }

    public static function getFaqConfig(): array
    {
        return self::getPage('products') ?? [
            'badge' => 'FAQ',
            'title' => 'Questions? We have answers.',
            'description' => 'Everything you need to know about our commercial printing, signage fabrication, and vehicle wrap services in Sydney.',
            'extra' => [
                'faq1_q' => 'How do I request a quote for my project?',
                'faq1_a' => 'Simply fill out our online enquiry form, give us a call at +61 449 987 411, or email info@printsignwrap.com.au. Provide rough dimensions, artwork if available, and installation details for a fixed quote within 24 hours.',
                'faq2_q' => 'What is the standard turnaround time?',
                'faq2_a' => 'Standard digital printing is completed in 2-3 business days. Commercial vehicle wraps and custom fabricated signs typically take 3-5 business days from artwork approval.',
                'faq3_q' => 'Do you provide professional on-site installation?',
                'faq3_a' => 'Yes! We provide licensed, insured installation across Greater Sydney and Riverwood for shopfront signs, lightboxes, 3D letters, window graphics, and vehicle fleet branding.',
                'faq4_q' => 'What file formats do you accept for artwork?',
                'faq4_a' => 'We prefer high-resolution vector files (PDF, EPS, or AI) with text outlined for printing. High-res JPEGs are accepted for photos.'
            ]
        ];
    }

    public static function getGlobalConfig(): array
    {
        return self::getPage('global') ?? [
            'title' => 'PrintSignWrap - Premium Signage & Vehicle Wraps Sydney',
            'badge' => '',
            'description' => 'Sydney\'s leading complete printing, signage, and vehicle wrap experts.',
            'extra' => [
                'seoProductsTitle' => 'Commercial Signage, Vehicle Wraps & Print Catalog Sydney | PrintSignWrap',
                'seoProductsDesc' => 'Explore our catalog of premium signage, custom vehicle wraps, digital printing, banners, and shopfront signs in Sydney.',
                'seoProductsKeywords' => 'signage sydney, vehicle wraps sydney, digital printing sydney, shopfront signs, 3d letters'
            ]
        ];
    }

    public static function getContactConfig(): array
    {
        return self::getPage('contact') ?? [
            'title' => 'Tell us about your project.',
            'badge' => 'Get In Touch',
            'description' => 'Drop a quick brief below. We\'ll review it and reply with a fixed quote.',
            'seo_title' => 'Get a Free Quote | Signage & Vehicle Wraps Sydney | PrintSignWrap',
            'seo_desc' => 'Request a fast, fixed quote for vehicle wraps, shopfront signage, and digital printing at 74A Belmore Road North, Riverwood NSW 2210. Call +61 449 987 411 today.',
            'seo_keywords' => '74a belmore road north, riverwood signage, vehicle wraps riverwood, print sign wrap contact',
            'extra' => [
                'phone' => '+61 449 987 411',
                'email' => 'info@printsignwrap.com.au',
                'studioAddress' => '74A Belmore Road North, Riverwood NSW 2210',
                'hoursTitle' => 'Studio Hours',
                'hoursTime' => 'Mon – Fri · 8:30am – 5:30pm',
                'hoursNote' => 'Saturdays by appointment.'
            ]
        ];
    }

    public static function getVehicleWrapsConfig(): array
    {
        return self::getPage('vehicle_wraps') ?? [
            'badge' => 'Sydney 3M Certified Wrap Specialists',
            'title' => 'Vehicle Wraps Sydney - Custom Car, Van & Fleet Wrapping',
            'description' => '<p>Turn your commercial vehicles into 24/7 mobile billboards with Sydney\'s leading vehicle wrapping specialists. At PrintSignWrap, we design, print, and install high-impact car wraps, trade ute graphics, commercial van signage, and full fleet branding across Greater Sydney and Riverwood.</p><p>Using premium cast vinyls from 3M and Avery Dennison paired with matching UV laminates, our wraps are engineered to endure the harsh Australian sun without peeling, fading, or shrinking.</p>',
            'seo_title' => 'Vehicle Wraps Sydney | Custom Car, Van & Ute Wraps | PrintSignWrap',
            'seo_desc' => 'Sydney\'s certified vehicle wrap specialists. Full & partial wraps for vans, utes, cars & trucks using 3M & Avery Dennison cast vinyl. Fixed quote & fast turnaround.',
            'seo_keywords' => 'vehicle wraps sydney, car wrap sydney, ute wrapping sydney, van wrap sydney, truck signage sydney, fleet wrapping sydney, vehicle wrap cost sydney',
            'extra' => [
                'heroImage' => 'public/assets/images/hero_van_wrap.png',
                'phone' => '+61 449 987 411',
                'productsHeading' => 'Our Commercial Vehicle Wrap Solutions',
                'guideHeading' => 'Engineered with 3M & Avery Dennison Commercial Cast Vinyl',
                'guideHtml' => '<p>Not all vinyl is created equal. Low-cost monomeric films shrink and crack under Sydney\'s intense UV radiation within 12 months. At PrintSignWrap, we exclusively use premium cast vinyl wrap films (such as 3M 2080 / 1080 series and Avery Dennison MPI 1105) with optically clear UV over-laminates.</p><p>Our climate-controlled vehicle bay in Riverwood ensures clean installation without dust nibs, silvering, or adhesive failure. Whether you need subtle door logo decals or a total color-change commercial fleet transformation, our 3M-certified installers ensure millimeter precision around complex body contours, deep recesses, and door handles.</p>',
                'pillar1_title' => '3M & Avery Certified Films',
                'pillar1_desc' => 'Genuine premium cast automotive vinyl backed by up to 7-year manufacturer UV durability.',
                'pillar2_title' => 'Paint Protection & Zero Residue',
                'pillar2_desc' => 'Safeguard your vehicle\'s OEM paint from stone chips, highway abrasion, and sun fading.',
                'pillar3_title' => 'Trade Fleet Management',
                'pillar3_desc' => 'Rapid turnaround color matching for single work utes up to 50+ commercial corporate vans.',
                'pillar4_title' => 'Sydney-Wide Mobile Installation',
                'pillar4_desc' => 'On-site installation available for Sydney dealerships, fleet depots, and logistics hubs.',
                'faq1_q' => 'How much does a vehicle wrap cost in Sydney?',
                'faq1_a' => 'Vehicle wrap pricing in Sydney depends on vehicle size and coverage. Spot graphics and door decals start from $450 - $900, partial wraps typically range from $1,200 - $2,500, and full commercial wraps start from $2,800 to $4,500+ using premium 3M or Avery cast vinyl. Contact us for a fixed, transparent quote.',
                'faq2_q' => 'How long does a commercial vehicle wrap last in Sydney?',
                'faq2_a' => 'When installed with premium cast vinyl and protective UV laminate, commercial vehicle wraps last 5 to 7 years under Australian sun conditions. We provide full care instructions to maximize wrap longevity.',
                'faq3_q' => 'Can vehicle wraps be removed without damaging original car paint?',
                'faq3_a' => 'Yes! Professional automotive wraps protect your original factory paint against stone chips, scratches, and sun fading. When it\'s time to sell or rebrand, our team safely removes the vinyl with zero residue or paint damage.',
                'faq4_q' => 'What turnaround time can I expect for a vehicle wrap in Sydney?',
                'faq4_a' => 'Once artwork is approved, printing and outgassing takes 2-3 business days. Physical installation typically takes 1-2 days depending on coverage. Rapid turnaround for trade fleets can be scheduled upon request.'
            ]
        ];
    }

    public static function getSignageConfig(): array
    {
        return self::getPage('signage') ?? [
            'badge' => 'Sydney Commercial Sign Makers',
            'title' => 'Business Signage Sydney - Shopfront, 3D Letters & Light Boxes',
            'description' => '<p>Your business signage is the highest-ROI investment you can make in physical branding. PrintSignWrap manufactures and installs architectural building signage, illuminated shopfront light boxes, dimensional 3D acrylic & fabricated metal letters, custom LED neon displays, and corflute signs for commercial properties across Sydney.</p><p>Every sign is engineered in-house using CNC routing, laser cutting, and UV-cured outdoor pigments designed to withstand high winds, rain, and intense UV exposure while maintaining vibrant day-and-night visibility.</p>',
            'seo_title' => 'Business Signage Sydney | Shopfront, 3D Letters & Light Boxes | PrintSignWrap',
            'seo_desc' => 'Elevate your commercial presence with Sydney\'s leading sign makers. 3D illuminated letters, shopfront signage, LED neon, acrylic reception signs & lightboxes.',
            'seo_keywords' => 'business signage sydney, shopfront signage sydney, 3d letter signage sydney, light box signage sydney, acrylic signage sydney, corflute signage sydney, pylon signage sydney',
            'extra' => [
                'heroImage' => 'public/uploads/custom-3d-letter-signage-1787308574.jpg',
                'phone' => '+61 449 987 411',
                'productsHeading' => 'Our Commercial Signage Solutions',
                'guideHeading' => 'Engineered for Compliance, Visibility & Longevity',
                'guideHtml' => '<p>From high-profile retail shopfronts in Sydney CBD and Parramatta to industrial warehouses in Silverwater and Alexandria, our licensed sign writers manage your signage project end-to-end. We assist with council DA requirements, structural engineering computations, illumination wiring, and on-site crane/cherry picker installation.</p><p>We build our signs to commercial Australian standards with heavy-gauge aluminum composite panels, stainless steel standoffs, and energy-efficient IP67 waterproof LED illumination.</p>',
                'pillar1_title' => '3D Dimensional & Halo Letters',
                'pillar1_desc' => 'Fabricated acrylic, aluminium, and stainless steel letters with front or halo LED illumination.',
                'pillar2_title' => 'Council DA & Wind Compliance',
                'pillar2_desc' => 'Engineered structural integrity and assistance with local Sydney municipal council approvals.',
                'pillar3_title' => 'Precision CNC & Laser Routing',
                'pillar3_desc' => 'Crisp micro-tolerances, pristine polished edges, and exact Pantone colour fidelity.',
                'pillar4_title' => 'Turnkey Installation Across Sydney',
                'pillar4_desc' => 'Fully licensed, insured installers with high-access cherry-pickers and certified electricians.',
                'faq1_q' => 'Do you provide on-site measurements and installation across Sydney?',
                'faq1_a' => 'Yes! Our signage consultants visit your Sydney premises to take laser measurements, inspect structural fixings, assess council visibility angles, and provide a comprehensive turnkey quote.',
                'faq2_q' => 'What is the turnaround time for custom shopfront and 3D signs?',
                'faq2_a' => 'Standard acrylic signs and corflutes are produced within 3 to 5 business days. Complex fabricated 3D letters, illuminated lightboxes, and structural pylon signs typically require 7 to 14 business days from design approval.',
                'faq3_q' => 'Are your illuminated light boxes and signs energy-efficient?',
                'faq3_a' => 'Yes. All our lightboxes and 3D halo-lit letters use commercial-grade low-voltage Samsung/Osram IP67 LED modules that use up to 80% less power than traditional fluorescent tubes with a 50,000+ hour operating lifespan.',
                'faq4_q' => 'Can you help with Sydney council signage permits?',
                'faq4_a' => 'Yes. We supply elevation drawings, structural specifications, and illumination details required for Development Applications (DA) and Complying Development Certificates (CDC) across Sydney councils.'
            ]
        ];
    }

    public static function getDigitalPrintingConfig(): array
    {
        return self::getPage('digital_printing') ?? [
            'badge' => 'High-Speed Commercial Digital Printing',
            'title' => 'Digital Printing Sydney - Commercial Booklets, Brochures, Folders & Stationery',
            'description' => '<p>High-definition commercial digital and offset printing for Sydney businesses demanding fast turnaround and flawless color fidelity. From corporate presentation folders, product booklets, and folded brochures to NCR carbonless invoice books, restaurant menus, and custom printed bags, PrintSignWrap delivers trade-grade print solutions.</p><p>We print on sustainably sourced, heavy-stock Australian paper and cardboards (up to 450gsm) with optional luxury finishes including soft-touch velvet lamination, spot UV varnish, metallic foil stamping, and custom die-cuts.</p>',
            'seo_title' => 'Digital Printing Sydney | Booklets, Folders & Stationery | PrintSignWrap',
            'seo_desc' => 'Sydney\'s trusted commercial digital printing shop. High-resolution booklets, presentation folders, brochures, invoice books & stationery. Fast Sydney dispatch.',
            'seo_keywords' => 'digital printing sydney, commercial printing sydney, booklet printing sydney, presentation folders sydney, brochure printing sydney, invoice books sydney',
            'extra' => [
                'heroImage' => 'public/assets/images/fav_brochures.png',
                'phone' => '+61 449 987 411',
                'productsHeading' => 'Our Digital & Offset Printing Solutions',
                'guideHeading' => 'Trade-Quality Finishing & Ultra-Fast Local Turnaround',
                'guideHtml' => '<p>Whether you require a short run of 50 presentation folders for a critical tender or 50,000 folded flyers for a Sydney-wide marketing blitz, our modern digital presses ensure razor-sharp typography and vibrant image reproduction.</p><p>All jobs are checked by our prepress graphic designers before production to eliminate resolution flaws and ensure precise trim lines. We offer express courier delivery across all Sydney suburbs.</p>',
                'pillar1_title' => 'Ultra-Sharp High-DPI Press Quality',
                'pillar1_desc' => 'Vibrant Pantone color matching and crisp micro-type resolution on premium stocks.',
                'pillar2_title' => 'Luxury Embellishments & Laminates',
                'pillar2_desc' => 'Soft-touch velvet, matte/gloss celloglaze, raised spot UV, and metallic gold/silver foil.',
                'pillar3_title' => 'Carbonless NCR & Custom Books',
                'pillar3_desc' => 'Sequential numbering, duplicate/triplicate copies, and wrap-around writing shields.',
                'pillar4_title' => 'Rapid Courier Delivery Across Sydney',
                'pillar4_desc' => 'Express dispatch to Sydney CBD, Western Sydney, North Shore, and South Sydney.',
                'faq1_q' => 'Can you print custom quantities and custom dimensions?',
                'faq1_a' => 'Yes! We cater to both short-run on-demand digital printing (from 25 units) and high-volume offset print runs with fully custom die-cut shapes, bespoke sizes, and specialized paper stocks.',
                'faq2_q' => 'Do you check artwork before printing?',
                'faq2_a' => 'Every order undergoes a rigorous prepress inspection. Our design team verifies bleed margins, safe zones, image resolution (300+ DPI), CMYK conversion, and font outlines before sending files to the press.',
                'faq3_q' => 'What paper stocks and cardboard weights do you offer?',
                'faq3_a' => 'We stock everything from lightweight 80gsm uncoated stationery bonds to heavy 350gsm and 450gsm premium artboards, textured linen stocks, Kraft paper, and synthetic tear-resistant waterproof stocks.',
                'faq4_q' => 'How fast can I receive my printed order in Sydney?',
                'faq4_a' => 'Standard digital print turnaround is 2 to 4 business days. Urgent same-day or next-day express printing is available for select items including flyers, business cards, and presentation documents.'
            ]
        ];
    }

    public static function getPrintDisplayConfig(): array
    {
        return self::getPage('print_display') ?? [
            'badge' => 'Sydney Events & Retail Displays',
            'title' => 'Print & Display Sydney - Pull Up Banners, Corflute & Exhibition Backdrops',
            'description' => '<p>Make a dominant impression at trade shows, corporate events, retail pop-ups, and outdoor exhibitions. PrintSignWrap produces high-resolution retractable pull-up banners, waterproof outdoor vinyl banners, real estate corflutes, custom vinyl stickers, canvas prints, and frosted privacy window films throughout Sydney.</p><p>We use heavy-duty hardware systems, anti-curl blockout fabrics, and scratch-resistant latex inks built to endure high foot traffic and outdoor weather.</p>',
            'seo_title' => 'Print & Display Sydney | Pull Up Banners, Flags & Exhibition Signs | PrintSignWrap',
            'seo_desc' => 'Sydney event and retail display printing. Premium pull up banners, outdoor vinyl banners, corflute signs, exhibition media walls & frosted window film. Fast turnaround.',
            'seo_keywords' => 'pull up banners sydney, banner printing sydney, corflute signs sydney, exhibition displays sydney, trade show banners sydney, vinyl banners sydney',
            'extra' => [
                'heroImage' => 'public/assets/images/fav_pull_up_banners.png',
                'phone' => '+61 449 987 411',
                'productsHeading' => 'Our Event & Retail Display Range',
                'guideHeading' => 'Heavy-Duty Hardware & Vivid Anti-Glare Fabrics',
                'guideHtml' => '<p>Cheaper pull-up banners curl at the edges and tilt awkwardly after a few uses. At PrintSignWrap, our display stands feature heavy-gauge aluminum bases, internal spring mechanisms, and satin anti-curl blockout media that remains perfectly flat under stage and venue spotlights.</p><p>For outdoor promotions, our reinforced vinyl banners feature welded hems and heavy-duty brass eyelets that resist wind shear and weather wear.</p>',
                'pillar1_title' => 'Anti-Curl Blockout Media',
                'pillar1_desc' => 'Engineered fabrics that never curl, wrinkle, or show base pole silhouettes.',
                'pillar2_title' => 'Weatherproof Outdoor Inks',
                'pillar2_desc' => 'UV-resistant and waterproof printing that won\'t run, smear, or fade in the rain.',
                'pillar3_title' => 'Padded Travel Bags Included',
                'pillar3_desc' => 'Every pull-up banner and portable display includes heavy-duty padded transport carry cases.',
                'pillar4_title' => 'Same-Week Event Dispatch',
                'pillar4_desc' => 'Rapid turnaround to meet tight conference, exhibition, and Sydney trade show deadlines.',
                'faq1_q' => 'Can pull up banner graphics be replaced later?',
                'faq1_a' => 'Yes! If you rebrand or launch a new campaign, you don\'t need to buy a new hardware unit. We can print and install replacement graphic skins directly into your existing pull-up banner cassette.',
                'faq2_q' => 'Are your outdoor vinyl banners hemmed and eyeletted?',
                'faq2_a' => 'Yes. All outdoor banners come standard with high-frequency welded perimeter hems and heavy nickel-plated brass eyelets spaced every 500mm for maximum wind resistance and secure cable tie mounting.',
                'faq3_q' => 'Do you print custom sizes for media walls and backdrops?',
                'faq3_a' => 'Yes. We fabricate custom width and height media walls, step-and-repeat photo backdrops, and exhibition booth fabrics up to 3.2 meters wide seamless by any length.',
                'faq4_q' => 'What is frosted window film used for?',
                'faq4_a' => 'Frosted etched window films provide architectural privacy for office meeting rooms, clinic consultation spaces, and shopfronts while allowing natural light to filter through. We can CNC computer-cut corporate logos directly into the film.'
            ]
        ];
    }

    public static function savePage(
        string $id, 
        ?string $title, 
        ?string $badge, 
        ?string $description, 
        array $extraContent, 
        ?string $seoTitle = null, 
        ?string $seoDesc = null, 
        ?string $seoKeywords = null
    ): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("
            INSERT INTO pages (id, title, badge, description, extra_content, seo_title, seo_desc, seo_keywords)
            VALUES (:id, :title, :badge, :description, :extra_content, :seo_title, :seo_desc, :seo_keywords)
            ON DUPLICATE KEY UPDATE
                title = VALUES(title),
                badge = VALUES(badge),
                description = VALUES(description),
                extra_content = VALUES(extra_content),
                seo_title = VALUES(seo_title),
                seo_desc = VALUES(seo_desc),
                seo_keywords = VALUES(seo_keywords)
        ");

        return $stmt->execute([
            'id' => $id,
            'title' => $title,
            'badge' => $badge,
            'description' => $description,
            'extra_content' => json_encode($extraContent),
            'seo_title' => $seoTitle,
            'seo_desc' => $seoDesc,
            'seo_keywords' => $seoKeywords
        ]);
    }
}
