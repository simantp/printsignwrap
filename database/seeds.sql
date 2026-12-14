-- Omnimark Database Seed Script
-- Default Admin User: admin / admin123

-- 1. Seed Roles
INSERT INTO `roles` (`id`, `name`, `description`) VALUES
(1, 'Administrator', 'Full site control including settings and users.'),
(2, 'Editor', 'Manage pages, products, categories and media.');

-- 2. Seed Permissions
INSERT INTO `permissions` (`id`, `name`, `description`) VALUES
(1, 'manage_products', 'Create, edit, and delete products'),
(2, 'manage_categories', 'Create, edit, and delete categories'),
(3, 'manage_pages', 'Hydrate and edit page content templates'),
(4, 'manage_media', 'Upload and delete media assets'),
(5, 'manage_settings', 'Modify site config, robots.txt, and admin passwords');

-- 3. Seed Role Permissions
INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5),
(2, 1), (2, 2), (2, 3), (2, 4);

-- 4. Seed Admin User (password: admin123)
INSERT INTO `users` (`id`, `username`, `password_hash`, `email`, `role_id`) VALUES
(1, 'admin', '$2y$10$p6tKayI2sJx/1rXaIRa4Eudu/V6pHOH/9a6ZKp6..NvreMGO/jt.y', 'info@omnimark.com.au', 1);

-- 5. Seed Default Categories
INSERT INTO `categories` (`id`, `name`, `parent_id`, `description`, `display_order`, `active`) VALUES
('signage', 'Signage', NULL, 'Custom indoor and outdoor signage built to last, engineered to elevate your brand presence.', 1, 1),
('print-display', 'Print & Display', NULL, 'Promote your brand at events or in-store with custom banners, flags, posters and trade show tables.', 2, 1),
('promo-gifting', 'Promo & Gifting', NULL, 'Create lasting impressions with custom branded merchandise, corporate apparel, and premium gift boxes.', 3, 1);

-- 6. Seed Default Products
INSERT INTO `products` (`id`, `name`, `sku`, `category_id`, `stock`, `price`, `sale_price`, `summary`, `description`, `active`, `featured`, `new`, `bestseller`) VALUES
('vehicle-wraps', 'Vehicle Wraps & Decals', 'SG-VWR-01', 'signage', 99, 'From $550', NULL, 'Turn your commercial vehicles or private car into mobile billboards with high-impact, durable wraps.', 'Our vehicle wraps and decals offer a cost-effective way to advertise your business 24/7. Whether you want a full vehicle wrap, a partial wrap, or custom vinyl decals, our in-house design team will create eye-catching designs that command attention. We print using state-of-the-art wide-format printers and laminate all wraps to protect against sun, wind, and rain.\n\nEvery wrap is installed by our certified, highly skilled sign writers, ensuring smooth edges and seamless vinyl application. Perfect for single commercial vans, delivery fleets, utility vehicles, or company cars.', 1, 1, 0, 1),
('shopfronts', 'Shopfront & 3D Letters', 'SG-SPF-01', 'signage', 99, 'From $1,200', NULL, 'Create a stunning first impression with architectural 3D letters and bespoke shopfront signage.', 'Elevate your brick-and-mortar storefront with dimensional letters and illuminated logos. We fabricate custom 3D letters from premium acrylic, aluminum, stainless steel, or timber, designed to fit your shopfront architecture. Choose from non-illuminated, halo-lit, or front-lit LED illumination configurations to make your business stand out day and night.\n\nOur team handles everything from municipal permits and building inspection specs to technical fabrication and expert rigging, ensuring your signage is safely and perfectly installed.', 1, 1, 0, 0),
('lightboxes', 'Lightboxes & Pylons', 'SG-LBOX-01', 'signage', 99, 'From $950', NULL, 'Double your street visibility with illuminated lightboxes and custom outdoor pylon signs.', 'Lightboxes and pylon signs offer unparalleled street exposure. Our custom lightboxes are built with heavy-duty aluminum extrusion frames, translucent acrylic faces, and brilliant, energy-efficient interior LED lighting. Pylon signs are engineered to stand tall in car parks, shopping plazas, and industrial blocks, attracting passing vehicle traffic.\n\nWe provide complete engineering certificates and structural calculations to ensure your pylons and projecting lightboxes meet local safety guidelines and wind ratings.', 1, 1, 0, 0),
('real-estate', 'Real Estate Signage', 'SG-REST-01', 'signage', 99, 'From $95', NULL, 'Sturdy corflutes, signboards, and flags to market commercial and residential listings.', 'High-quality, vibrant real estate signage is the key to attracting prospective buyers. We print photo-quality listing signboards, corrugated plastic (corflute) pointers, structural frame signboards, and teardrop flags. All signage features high-resolution UV print to keep agent branding sharp and images popping in harsh sunlight.\n\nWe offer volume discounts for active agencies and rapid turnaround to accommodate tight launch deadlines.', 1, 1, 0, 0),
('exhibition', 'Exhibition & Displays', 'PR-EXHB-01', 'print-display', 99, 'From $1,490', NULL, 'Custom trade show booths, custom fabric backdrops, and promotional display counters.', 'Make an impact at your next industry convention or exhibition. We design and print complete display setups including seamless tension fabric walls, custom counters, backdrop displays, pop-up towers, and modular trade show booths. Everything is engineered to be lightweight, easy to assemble, and highly portable.', 1, 1, 0, 0),
('flags-banners', 'Flags & Vinyl Banners', 'PR-FLGB-01', 'print-display', 99, 'From $85', NULL, 'Heavy-duty outdoor banners, mesh fencing wraps, and custom teardrop promotional flags.', 'Promote events, construction developments, or temporary retail sales with high-impact outdoor vinyl banners and custom promotional flags. We supply heavy-duty 440gsm or 510gsm outdoor banners, wind-friendly mesh banners, teardrop flags, and feather flags. All banners include double-stitched hems and nickel-plated eyelets for secure installation.', 1, 1, 0, 0),
('pullup-banners', 'Pull Up Banners', 'PR-PUB-01', 'print-display', 99, 'From $125', NULL, 'Portable, double-sided roller banners for presentations, retail displays, and events.', 'The ultimate tool for portable branding. Our pull-up (roller) banners feature heavy-duty anodized aluminum bases, smooth retraction mechanisms, and curl-resistant blockout polyester banner films. Ideal for trade show corridors, foyer greetings, boardroom presentations, or retail POS displays. Includes a padded carry bag.', 1, 1, 0, 0),
('stationery', 'Corporate Stationery', 'PR-STAT-01', 'print-display', 99, 'From $95', NULL, 'Premium business cards, branded letterheads, presentation folders, and envelopes.', 'Establish professional credibility with coordinated corporate stationery. We print premium double-sided business cards (available with matte, gloss, or velvet celloglaze laminates, spot UV, or metallic foil embellishments), branded letterheads, envelopes, and customized presentation folders. Perfect for legal offices, corporate companies, and tradespeople.', 1, 1, 0, 0),
('apparel', 'Branded Corporate Apparel', 'PM-APPR-01', 'promo-gifting', 99, 'From $35', NULL, 'Embroidered polo shirts, custom screen-printed work uniforms, and promotional merchandise.', 'Uniform your staff or supply promotional giveaways with custom branded apparel. We provide premium embroidery and high-resolution screen-printing/direct-to-film printing on corporate polos, heavy-duty work uniforms, high-vis safety vests, jackets, and caps. We source only durable, color-fast garments designed for daily wear.', 1, 1, 1, 0),
('merchandise', 'Branded Merchandise', 'PM-MERCH-01', 'promo-gifting', 99, 'From $2.50', NULL, 'Engraved metal pens, branded ceramic mugs, custom keyrings, and corporate giveaways.', 'Keep your brand top-of-mind with high-quality promotional giveaways. Choose from our catalog of engravable metal pens, printed ceramic mugs, insulated drink bottles, custom keyrings, tote bags, and USB drives. Perfect for client onboarding, seminar merchandise, or tradeshow giveaways.', 1, 1, 0, 0),
('hampers', 'Custom Gift Hampers', 'PM-HAMP-01', 'promo-gifting', 99, 'From $110', NULL, 'Bespoke corporate gift hampers with curated local products and custom branded packaging.', 'Deliver premium corporate gifting with bespoke gourmet hampers. We curate luxury gift baskets featuring premium wines, local artisanal chocolates, corporate-branded merchandise, and custom handwritten cards. Housed in premium timber boxes or elegant presentation cases branded with your corporate logo.', 1, 1, 0, 0);

-- 7. Seed Product Images
INSERT INTO `product_images` (`product_id`, `image_path`, `is_primary`) VALUES
('vehicle-wraps', 'assets/images/fav_vehicle_wrap.png', 1),
('vehicle-wraps', 'assets/images/hero_van_wrap.png', 0),
('shopfronts', 'assets/images/fav_shopfront.png', 1),
('lightboxes', 'assets/images/hero_van_wrap.png', 1),
('lightboxes', 'assets/images/fav_shopfront.png', 0),
('real-estate', 'assets/images/real_estate_sign.png', 1),
('real-estate', 'assets/images/fav_brochures.png', 0),
('exhibition', 'assets/images/exhibition_booth.png', 1),
('flags-banners', 'assets/images/fav_pull_up_banners.png', 1),
('pullup-banners', 'assets/images/fav_pull_up_banners.png', 1),
('stationery', 'assets/images/fav_brochures.png', 1),
('apparel', 'assets/images/branded_apparel.png', 1),
('merchandise', 'assets/images/fav_merchandise.png', 1),
('hampers', 'assets/images/fav_gift_hamper.png', 1);

-- 8. Seed Product Specs (Key bullet points)
INSERT INTO `product_specs` (`product_id`, `feature_text`) VALUES
('vehicle-wraps', 'Heavy-duty cast wrap vinyl with protective gloss/matte UV laminate'),
('vehicle-wraps', 'Scratch-proof, weather-resistant, and fade-resistant inks'),
('vehicle-wraps', 'Conforms seamlessly to deep recesses, channels, and curves'),
('vehicle-wraps', 'Easily removable without damaging original paintwork'),
('vehicle-wraps', 'Complete design, manufacturing, and installation service'),
('shopfronts', 'Custom letter depths from 10mm to 200mm'),
('shopfronts', 'Premium weather-resistant materials for outdoor durability'),
('shopfronts', 'Energy-efficient LED modules with water-resistant casings'),
('shopfronts', 'Color-matched acrylic and metal coatings to match your brand style'),
('shopfronts', 'Full rigging and electrical connection by certified tradespeople'),
('lightboxes', 'Single-sided wall-mount or double-sided projecting lightboxes'),
('lightboxes', 'Sturdy heavy-gauge aluminum frames painted to your color spec'),
('lightboxes', 'Translucent graphics printed at high resolution for vibrant illumination'),
('lightboxes', 'High-power internal LED bars with even light dispersion'),
('lightboxes', 'Engineering certified structures for pylon signs'),
('real-estate', 'Stiff, thick corflute or heavy-duty metal signboard options'),
('real-estate', 'Weatherproof UV-cured inks prevent fading in harsh sunlight'),
('real-estate', 'Complete structural frames and spikes for lawn mounting'),
('real-estate', 'Available in matching pointer sizes and open-home signage packs'),
('real-estate', 'Rapid 24-48 hour print turnaround for active listings'),
('exhibition', 'High-impact dye-sublimation print on premium stretch polyester fabric'),
('exhibition', 'Tool-free setup with push-button aluminum tubing frames'),
('exhibition', 'Wrinkle-resistant and machine-washable fabric prints'),
('exhibition', 'Double-sided printing option for maximum booth visibility'),
('exhibition', 'Heavy-duty padded nylon transit cases included for transport'),
('flags-banners', 'Wind-permeable mesh structure or solid 510gsm PVC options'),
('flags-banners', 'Double-stitched hems with heavy-duty brass eyelets every 500mm'),
('flags-banners', 'Fade-resistant UV stable inks designed for extreme sun exposure'),
('flags-banners', 'Swivel-mounting ground spikes or concrete cross-bases for flags'),
('flags-banners', 'Full print range of sizes from 2m to 5m in height'),
('pullup-banners', 'Anti-curl blockout film keeps banner flat and crisp'),
('pullup-banners', 'Precision-engineered internal retraction spring ensures smooth roll'),
('pullup-banners', 'Rigid canvas carry cases with thick foam protection lining'),
('pullup-banners', 'Available in standard 850mm x 2000mm and wide sizes'),
('pullup-banners', 'Printed in high-resolution photo quality with eco-solvent inks'),
('stationery', 'Premium 350gsm or 450gsm card stock with deluxe celloglaze finishes'),
('stationery', 'Laser-guaranteed 100gsm and 120gsm premium bond letterhead stocks'),
('stationery', 'Custom die-cut pocket shapes for folders to house documents'),
('stationery', 'Pantone spot color matching ensures strict brand consistency'),
('stationery', 'Eco-friendly recycled card options available on request'),
('apparel', 'High-density embroidery using premium fade-resistant threads'),
('apparel', 'Hard-wearing, breathable, and odor-resistant fabric selections'),
('apparel', 'Industrial-grade screen print ink prevents cracking or peeling'),
('apparel', 'Individual tagging and folding options for giveaways'),
('apparel', 'Wide size availability from XS up to 5XL in standard ranges'),
('merchandise', 'Precision laser engraving or high-durability pad printing options'),
('merchandise', 'Toxin-free, BPA-free plastic and metal drink containers'),
('merchandise', 'Premium grade packaging boxes for corporate presentation sets'),
('merchandise', 'Bulk purchase discounts for event quantities'),
('merchandise', 'Eco-friendly bamboo, cork, and organic cotton materials'),
('hampers', 'Custom double-sided branded cardboard or engraved timber packaging'),
('hampers', 'Gourmet local produce and wines sourced from boutique suppliers'),
('hampers', 'Direct shipping to multiple recipient addresses with card insert'),
('hampers', 'Bespoke customization options to match your corporate colors'),
('hampers', 'Carefully packed and padded in protective secure transit boxes');

-- 9. Seed Product Details (Key parameters)
INSERT INTO `product_details` (`product_id`, `parameter_name`, `parameter_value`) VALUES
('vehicle-wraps', 'Material', 'Premium Cast Wrap Vinyl (3M / Avery Dennison)'),
('vehicle-wraps', 'Lifespan', '3 - 5 Years (Depending on exposure)'),
('vehicle-wraps', 'Best For', 'Vans, Utes, Cars, Fleet Vehicles, Trucks'),
('vehicle-wraps', 'Lead Time', '3 - 5 Business Days (After proof approval)'),
('vehicle-wraps', 'Warranty', '3-Year installation and material warranty'),
('shopfronts', 'Material', 'Acrylic, ACM, Aluminum, or Stainless Steel'),
('shopfronts', 'Lifespan', '5 - 10 Years'),
('shopfronts', 'Best For', 'Retail Stores, Corporate Offices, Cafes, Showrooms'),
('shopfronts', 'Lead Time', '7 - 10 Business Days'),
('shopfronts', 'Illumination', 'High-efficiency LED (12v Low Voltage)'),
('lightboxes', 'Material', 'Extruded Aluminum Frame & Opal Acrylic Face'),
('lightboxes', 'Lifespan', '5 - 8 Years'),
('lightboxes', 'Best For', 'Driveways, Plaza Entrances, Wall Projecting Signage'),
('lightboxes', 'Lead Time', '10 - 14 Business Days'),
('lightboxes', 'Wind Rating', 'Region B (Brisbane compliant structural steel)'),
('real-estate', 'Material', '5mm Corflute or 3mm Alupanel'),
('real-estate', 'Lifespan', '1 - 2 Years (Outdoor exposure)'),
('real-estate', 'Best For', 'Property Sales, Site Signs, Development Notices'),
('real-estate', 'Lead Time', '24 - 48 Hours'),
('real-estate', 'Sizes', '900x600, 1200x900, 1800x1200, 2400x1200'),
('exhibition', 'Material', 'Anodized Aluminum Tube Frame & Polyester Knit Fabric'),
('exhibition', 'Setup Time', '15 - 20 Minutes (2 people, tool-free)'),
('exhibition', 'Best For', 'Expos, Trade Shows, Corporate Conventions, Foam boards'),
('exhibition', 'Lead Time', '5 - 7 Business Days'),
('exhibition', 'Print Type', 'Dye-sublimation tension fabric print'),
('flags-banners', 'Material', '510gsm Frontlit PVC Banner or 115gsm Knitted Polyester'),
('flags-banners', 'Lifespan', '2 - 3 Years (Outdoor exposure)'),
('flags-banners', 'Best For', 'Fences, Construction Barriers, Events, Showrooms'),
('flags-banners', 'Lead Time', '2 - 3 Business Days'),
('flags-banners', 'Wind rating', 'Region B compliant'),
('pullup-banners', 'Material', 'Anodized Aluminum Base & Polyester Satin Film'),
('pullup-banners', 'Weight', '3.5kg - 5.5kg (Including padded carry bag)'),
('pullup-banners', 'Best For', 'Receptions, Trade Shows, Shop Displays, Presenters'),
('pullup-banners', 'Lead Time', '24 - 48 Hours'),
('pullup-banners', 'Banner Size', '850mm (W) x 2000mm (H) (Standard)'),
('stationery', 'Paper Stock', '350gsm-450gsm Artboard (Cards) / 100gsm Bond (Letterhead)'),
('stationery', 'Finishes', 'Matte, Gloss, Velvet Celloglaze, Spot UV, Foil Embellish'),
('stationery', 'Best For', 'Legal Firms, Corporate Offices, Business Rebranding'),
('stationery', 'Lead Time', '3 - 5 Business Days'),
('stationery', 'Recyclable', 'Yes (Eco-conscious stocks available)'),
('apparel', 'Garments', 'Polo Shirts, T-Shirts, Oxford Shirts, Softshells, High Vis'),
('apparel', 'Branding', 'High-density Embroidery or DTF / Screen Print'),
('apparel', 'Best For', 'Team Uniforms, Promo Workwear, Retail staff, Giveaways'),
('apparel', 'Lead Time', '5 - 7 Business Days'),
('apparel', 'Garment Sourcing', 'AS Colour, Biz Collection, JBs Wear, Syzmik'),
('merchandise', 'Product Range', 'Metal/Plastic Pens, Ceramic Mugs, Drink Bottles, Tote Bags'),
('merchandise', 'Branding', 'Pad Print, Laser Engrave, Rotary Digital, Sublimation'),
('merchandise', 'Best For', 'Conference Giveaways, Client Onboarding, Brand Marketing'),
('merchandise', 'Lead Time', '7 - 10 Business Days'),
('merchandise', 'Min Quantity', '100 Units (Varies by product)'),
('hampers', 'Hamper Box', 'Premium Pinewood Sliding Box or Rigid Cardboard Presentation Box'),
('hampers', 'Branding', 'Logo Engraved on Wood lid or Silver Foil on Cardboard'),
('hampers', 'Best For', 'Corporate Settlement Gifts, Employee Milestones, Christmas Gifting'),
('hampers', 'Lead Time', '3 - 5 Business Days'),
('hampers', 'Shipping', 'Australia-wide courier dispatch');

-- 10. Seed Page Content
INSERT INTO `pages` (`id`, `title`, `badge`, `description`, `extra_content`, `seo_title`, `seo_desc`, `seo_keywords`) VALUES
('home', 
 'Brands that are impossible to miss.', 
 'Vehicle | Wraps | Signage', 
 'From vehicle wraps and building signage to trade show displays and offset printing, we design, print, and install high-impact signage that gets your brand noticed. Choose Sydney\'s leading signage team.', 
 '{"heroBtnQuoteText":"Get a free quote","heroBtnWorkText":"View our work","statClients":"2,400+","statYears":"12","statTurnaround":"< 24h","showcaseTitle":"A few favourites from the studio.","showcaseDesc":"From cars to high-rises, browse our gallery of recent projects to find inspiration for your brand\'s next step.","whyTitle":"Studio-grade craft, end-to-end.","whyDesc":"From the first sketch to the final install, our sign writers bring your brand to life with premium materials and flawless installation."}', 
 'Print Sign Wrap | Best Printing Solution in Sydney', 
 'Sydney\'s leading signage and vehicle wrap agency. High-impact wraps, shopfront letters, print, displays, and promotional gifting designed and installed by certified experts.', 
 'signage, vehicle wraps, sydney wraps, 3d letters, print, displays, gifting'),

('about', 
 'A signage studio that treats every job like a brand launch.', 
 'About The Studio', 
 'Omnimark is a small Sydney studio specialising in signage, print and promotional products. We started in 2013 with one wide-format printer and a stubborn belief that every business — corner cafe to national fleet — deserves work that\'s considered, durable and properly installed.', 
 '{"heroP1":"Omnimark is a small Sydney studio specialising in signage, print and promotional products. We started in 2013 with one wide-format printer and a stubborn belief that every business — corner cafe to national fleet — deserves work that\'s considered, durable and properly installed.","heroP2":"We don\'t run an online store. Every project starts with a quick inquiry, a real conversation and a fixed quote.","heroBtnText":"Start a project"}', 
 'About Us - Print Sign Wrap Sydney', 
 'Learn about Omnimark, Sydney\'s leading signage, print, and vehicle wrap studio. Founded in 2013 on craft-led, end-to-end design and installation.', 
 'about omnimark, sign writers, sign agency, sydney print studio'),

('contact', 
 'Tell us about your project.', 
 'Get In Touch', 
 'Drop a quick brief below. We\'ll review it and reply with a fixed quote — usually within one business day.', 
 '{"phone":"1300 792 272","email":"info@omnimark.com.au","studioAddress":"Sydney, NSW, Australia","hoursTitle":"Studio Hours","hoursTime":"Mon – Fri · 8:30am – 5:30pm","hoursNote":"Saturdays by appointment."}', 
 'Contact Us - Print Sign Wrap Sydney', 
 'Get a free quote for your signage, vehicle wrap, custom printing, or branded merchandise project in Sydney. Send us your brief today.', 
 'contact omnimark, free quote, enquire, request brief'),

('global', 
 'Print Sign Wrap | Best Printing Solution in Sydney', 
 NULL, 
 'Sydney\'s professional signage and vehicle wrap agency. Delivering premium design, manufacturing, and installation.', 
 '{"seoProductsTitle":"Products Catalog - Print Sign Wrap Sydney","seoProductsDesc":"Explore our catalog of premium signage, custom offset print, banners, vehicle wraps, and branded corporate gifts in Sydney.","seoProductsKeywords":"catalog, signage range, banners, gift hampers, uniforms"}', 
 NULL, 
 NULL, 
 NULL);

-- 11. Seed Default Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('robots', 'User-agent: *\nAllow: /\n\nSitemap: http://localhost:8080/sitemap.xml');
