<style>
.sf-home { --sf-home-accent: var(--sf-accent, var(--accent-color)); color: var(--sf-text, var(--text-primary)); }
.sf-home section { padding: 3rem 0; }
.sf-home h1, .sf-home h2 { font-family: var(--font-heading); }
.sf-prod { background: var(--sf-card-bg, var(--card-bg)); border: 1px solid var(--sf-border, var(--border-color)); overflow: hidden; }
.sf-prod__media { display: block; overflow: hidden; }
.sf-prod__media img { width: 100%; height: 100%; object-fit: cover; transition: transform .35s; }
.sf-prod:hover .sf-prod__media img { transform: scale(1.04); }
.sf-prod__placeholder { display: flex; align-items: center; justify-content: center; background: var(--sf-border); color: var(--sf-text-muted); min-height: 180px; font-size: 2rem; }
.sf-prod__body { padding: 1rem; }
.sf-prod__cat { font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; color: var(--sf-text-muted); margin-bottom: .25rem; }
.sf-prod__name { font-size: 1rem; margin-bottom: .5rem; }
.sf-prod__name a { color: inherit; text-decoration: none; }
.sf-prod__price strong { color: var(--sf-home-accent); }
.sf-prod__price s { color: var(--sf-text-muted); margin-right: .35rem; font-size: .85rem; }
.sf-cta { text-align: center; background: color-mix(in srgb, var(--sf-home-accent) 8%, var(--sf-body-bg, #fff)); padding: 3.5rem 0; margin-top: 1rem; }
/* Hero variants */
.sf-hero-split { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center; padding: 4rem 0; background: var(--sf-body-bg); }
.sf-hero-split__visual { background: linear-gradient(135deg, var(--sf-home-accent), var(--sf-secondary)); min-height: 320px; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 4rem; }
.sf-hero-editorial { text-align: center; padding: 5rem 1rem; border-bottom: 1px solid var(--sf-border); }
.sf-hero-editorial h1 { font-size: clamp(2.5rem, 5vw, 4rem); letter-spacing: .02em; margin-bottom: 1rem; }
.sf-hero-fullscreen { min-height: 85vh; display: flex; align-items: flex-end; padding: 4rem 0; background: linear-gradient(to top, rgba(0,0,0,.75), transparent), linear-gradient(135deg, #222, var(--sf-home-accent)); color: #fff; }
.sf-hero-promo { background: var(--sf-nav-bg); color: #fff; padding: 3rem 0; }
.sf-hero-promo .promo-box { background: var(--sf-home-accent); color: #fff; padding: 1.5rem; border-radius: 8px; margin-bottom: 1rem; text-align: center; font-weight: 700; }
.sf-hero-neon { background: #050508; color: #fff; padding: 4rem 0; border: 2px solid var(--sf-home-accent); box-shadow: 0 0 40px color-mix(in srgb, var(--sf-home-accent) 30%, transparent); margin: 1rem; border-radius: 8px; }
.sf-hero-neon h1 { text-shadow: 0 0 20px var(--sf-home-accent); }
.sf-hero-room { padding: 4rem 0; background: var(--sf-header-bg); }
.sf-hero-room .room-visual { height: 280px; background: linear-gradient(180deg, color-mix(in srgb, var(--sf-home-accent) 15%, #fff), var(--sf-body-bg)); border-radius: 12px; margin-top: 2rem; }
.sf-hero-tech { display: flex; gap: 2rem; align-items: center; padding: 3rem 0; border-bottom: 3px solid var(--sf-home-accent); flex-wrap: wrap; }
.sf-hero-tech .spec-icons { display: flex; gap: 1.5rem; flex-wrap: wrap; }
.sf-hero-tech .spec-icons span { border: 2px solid var(--sf-border); padding: .75rem 1rem; font-size: .8rem; font-weight: 700; }
.sf-hero-eco { padding: 4rem 0; background: radial-gradient(ellipse at top, color-mix(in srgb, var(--sf-home-accent) 20%, #fff), var(--sf-body-bg)); clip-path: ellipse(120% 100% at 50% 0%); margin-bottom: -2rem; }
.sf-hero-beauty { padding: 5rem 0; text-align: center; background: linear-gradient(180deg, color-mix(in srgb, var(--sf-home-accent) 12%, #fff), var(--sf-body-bg)); }
.sf-hero-street { background: #000; color: #fff; padding: 5rem 0 3rem; }
.sf-hero-street h1 { font-size: clamp(3rem, 10vw, 7rem); font-weight: 900; text-transform: uppercase; line-height: .9; margin: 0; }
.sf-hero-vintage { text-align: center; padding: 4rem 1rem 2rem; letter-spacing: .3em; text-transform: uppercase; }
.sf-hero-vintage h1 { font-size: 1.5rem; font-weight: 400; }
.sf-hero-kids { background: linear-gradient(135deg, var(--sf-home-accent), var(--sf-secondary)); color: #fff; padding: 3rem 0; border-radius: 0 0 40px 40px; text-align: center; }
.sf-hero-deals { background: var(--sf-home-accent); color: #fff; padding: 2rem 0; text-align: center; }
.sf-hero-deals h1 { font-size: 2.5rem; font-weight: 900; }
.sf-hero-artisan { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; padding: 3rem 0; align-items: center; }
.sf-hero-artisan blockquote { font-style: italic; border-left: 4px solid var(--sf-home-accent); padding-left: 1rem; font-size: 1.25rem; }
.sf-hero-luxury { min-height: 70vh; display: flex; align-items: center; justify-content: center; background: #000; color: #fff; text-align: center; }
.sf-hero-luxury h1 { color: var(--sf-home-accent); letter-spacing: .5em; text-transform: uppercase; font-size: 1rem; font-weight: 400; }
.sf-hero-luxury p { font-size: clamp(2rem, 5vw, 3.5rem); font-family: var(--font-heading); margin-top: 1rem; }
.sf-hero-minimal { padding: 4rem 0 2rem; max-width: 720px; }
.sf-hero-minimal h1 { font-size: 2rem; font-weight: 600; margin-bottom: .5rem; }
.sf-hero-menu { text-align: center; padding: 3rem 0; border-top: 3px double var(--sf-home-accent); border-bottom: 3px double var(--sf-home-accent); background: var(--sf-header-bg); }
/* Category variants */
.sf-cats-icon-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 1rem; }
.sf-cats-icon-grid a { text-align: center; padding: 1.5rem 1rem; border: 1px solid var(--sf-border); border-radius: 12px; text-decoration: none; color: inherit; }
.sf-cats-icon-grid i { display: block; font-size: 1.5rem; color: var(--sf-home-accent); margin-bottom: .5rem; }
.sf-cats-elegant { columns: 2; gap: 2rem; max-width: 600px; margin: 0 auto; }
.sf-cats-elegant a { display: block; padding: .75rem 0; border-bottom: 1px solid var(--sf-border); text-decoration: none; color: inherit; font-family: var(--font-heading); }
.sf-cats-pills { display: flex; flex-wrap: wrap; gap: .5rem; justify-content: center; }
.sf-cats-pills a { padding: .5rem 1.25rem; border: 1px solid var(--sf-border); text-decoration: none; color: inherit; text-transform: uppercase; font-size: .75rem; letter-spacing: .1em; }
.sf-cats-mosaic { display: grid; grid-template-columns: repeat(4, 1fr); gap: .75rem; }
.sf-cats-mosaic a { aspect-ratio: 1; display: flex; align-items: center; justify-content: center; background: var(--sf-card-bg); border: 2px solid var(--sf-border); text-decoration: none; color: inherit; font-weight: 700; font-size: .85rem; text-align: center; padding: .5rem; }
.sf-cats-neon { display: flex; flex-wrap: wrap; gap: .5rem; }
.sf-cats-neon a { padding: .5rem 1rem; border: 1px solid var(--sf-home-accent); color: var(--sf-home-accent); text-decoration: none; box-shadow: 0 0 10px color-mix(in srgb, var(--sf-home-accent) 25%, transparent); }
.sf-cats-rooms { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1rem; }
.sf-cats-rooms a { min-height: 120px; display: flex; align-items: end; padding: 1rem; background: color-mix(in srgb, var(--sf-home-accent) 10%, var(--sf-card-bg)); text-decoration: none; color: inherit; font-weight: 700; font-size: 1.1rem; border-radius: 8px; }
.sf-cats-tabs { display: flex; border-bottom: 2px solid var(--sf-border); overflow-x: auto; }
.sf-cats-tabs a { padding: .85rem 1.5rem; text-decoration: none; color: var(--sf-text-muted); font-weight: 600; white-space: nowrap; border-bottom: 3px solid transparent; margin-bottom: -2px; }
.sf-cats-tabs a:hover { color: var(--sf-home-accent); border-bottom-color: var(--sf-home-accent); }
.sf-cats-eco { display: flex; gap: 1rem; overflow-x: auto; padding-bottom: .5rem; }
.sf-cats-eco a { flex: 0 0 130px; text-align: center; padding: 1.25rem .75rem; border-radius: 50%; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; background: var(--sf-card-bg); border: 2px solid var(--sf-home-accent); text-decoration: none; color: inherit; font-size: .8rem; font-weight: 600; }
.sf-cats-soft a { padding: .4rem 1rem; margin: .25rem; display: inline-block; border-radius: 999px; background: color-mix(in srgb, var(--sf-home-accent) 10%, #fff); text-decoration: none; color: inherit; }
.sf-cats-street { display: flex; flex-wrap: wrap; gap: .35rem; }
.sf-cats-street a { background: #000; color: #fff; padding: .35rem .75rem; font-size: .7rem; font-weight: 800; text-transform: uppercase; text-decoration: none; }
.sf-cats-vintage a { display: inline-block; margin: 0 1rem; font-size: .7rem; letter-spacing: .2em; text-transform: uppercase; color: var(--sf-text-muted); text-decoration: none; }
.sf-cats-bubbles { display: flex; flex-wrap: wrap; gap: .75rem; justify-content: center; }
.sf-cats-bubbles a { padding: .75rem 1.5rem; border-radius: 999px; border: 3px solid var(--sf-home-accent); font-weight: 700; text-decoration: none; color: inherit; box-shadow: 0 4px 0 var(--sf-home-accent); }
.sf-cats-aisle a { display: flex; justify-content: space-between; padding: .65rem 0; border-bottom: 1px dashed var(--sf-border); text-decoration: none; color: inherit; }
.sf-cats-handmade { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
.sf-cats-handmade a { border: 2px dashed var(--sf-border); padding: 1rem; text-align: center; text-decoration: none; color: inherit; }
.sf-cats-luxury { text-align: center; }
.sf-cats-luxury a { margin: 0 1.5rem; letter-spacing: .25em; text-transform: uppercase; font-size: .7rem; color: var(--sf-text-muted); text-decoration: none; }
.sf-cats-text a { display: block; padding: .5rem 0; color: var(--sf-text-muted); text-decoration: none; border-bottom: 1px solid var(--sf-border); }
.sf-cats-menu { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0; border: 1px dashed var(--sf-border); }
.sf-cats-menu a { padding: 1rem; text-align: center; border: 1px dashed var(--sf-border); text-decoration: none; color: inherit; font-weight: 600; }
/* Product layout variants */
.sf-prods-grid-4 { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1.25rem; }
.sf-prods-grid-4 .sf-prod__media { height: 200px; }
.sf-prods-editorial-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 2rem; }
.sf-prods-editorial-2 .sf-prod { border: none; border-bottom: 1px solid var(--sf-border); border-radius: 0; }
.sf-prods-editorial-2 .sf-prod__media { height: 320px; }
.sf-prods-lookbook { display: flex; gap: 1rem; overflow-x: auto; padding-bottom: 1rem; }
.sf-prods-lookbook .sf-prod { flex: 0 0 280px; border: none; }
.sf-prods-lookbook .sf-prod__media { height: 360px; }
.sf-prods-dense { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: .75rem; }
.sf-prods-dense .sf-prod__media { height: 140px; }
.sf-prods-dense .sf-prod__body { padding: .65rem; font-size: .85rem; }
.sf-prods-neon-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
.sf-prods-neon-3 .sf-prod { border-color: var(--sf-home-accent); box-shadow: 0 0 15px color-mix(in srgb, var(--sf-home-accent) 15%, transparent); background: #0a0a12; color: #fff; }
.sf-prods-spacious-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 2.5rem; }
.sf-prods-spacious-2 .sf-prod__media { height: 280px; }
.sf-prods-horizontal .sf-prod { display: grid; grid-template-columns: 140px 1fr; gap: 1rem; align-items: center; margin-bottom: 1rem; }
.sf-prods-horizontal .sf-prod__media { height: 120px; }
.sf-prods-eco .sf-prod { border-radius: 16px; position: relative; }
.sf-prods-eco .sf-prod::before { content: 'Eco'; position: absolute; top: .5rem; left: .5rem; background: var(--sf-home-accent); color: #fff; font-size: .65rem; padding: .15rem .5rem; border-radius: 999px; z-index: 1; }
.sf-prods-beauty { display: flex; gap: 1.25rem; overflow-x: auto; }
.sf-prods-beauty .sf-prod { flex: 0 0 240px; border-radius: 20px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,.06); }
.sf-prods-masonry { columns: 3; gap: 1rem; }
.sf-prods-masonry .sf-prod { break-inside: avoid; margin-bottom: 1rem; }
.sf-prods-boutique-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 3rem; max-width: 900px; margin: 0 auto; }
.sf-prods-boutique-2 .sf-prod { border: none; text-align: center; }
.sf-prods-kids .sf-prod { border-radius: 24px; border-width: 3px; border-color: var(--sf-home-accent); }
.sf-prods-kids .sf-prod__media { border-radius: 20px 20px 0 0; }
.sf-prods-list .sf-prod { display: grid; grid-template-columns: 80px 1fr auto auto; gap: 1rem; align-items: center; margin-bottom: .5rem; padding: .75rem; border-radius: 4px; }
.sf-prods-list .sf-prod__media { height: 60px; width: 80px; }
.sf-prods-list .sf-prod__price { font-size: 1.25rem; font-weight: 800; color: var(--sf-home-accent); }
.sf-prods-craft .sf-prod { border-style: dashed; }
.sf-prods-luxury .sf-prod { border: none; background: transparent; }
.sf-prods-luxury .sf-prod__media { height: 400px; }
.sf-prods-luxury .sf-prod__name { font-family: var(--font-heading); font-size: 1.25rem; letter-spacing: .05em; }
.sf-prods-minimal .sf-prod { display: flex; justify-content: space-between; align-items: center; border: none; border-bottom: 1px solid var(--sf-border); border-radius: 0; padding: 1rem 0; background: transparent; }
.sf-prods-minimal .sf-prod__media { display: none; }
.sf-prods-menu .sf-prod { display: grid; grid-template-columns: 1fr auto; gap: 1rem; border: none; border-bottom: 1px dotted var(--sf-border); border-radius: 0; background: transparent; align-items: start; }
.sf-prods-menu .sf-prod__media { display: none; }
.sf-prods-menu .sf-prod__name { font-weight: 600; }
.sf-section-head { margin-bottom: 2rem; }
.sf-section-head h2 { font-size: 1.75rem; margin-bottom: .35rem; }
.sf-section-head p { color: var(--sf-text-muted); margin: 0; }
@media (max-width: 768px) {
    .sf-hero-split, .sf-hero-artisan { grid-template-columns: 1fr; }
    .sf-cats-mosaic { grid-template-columns: repeat(2, 1fr); }
    .sf-prods-neon-3, .sf-prods-editorial-2, .sf-prods-spacious-2, .sf-prods-boutique-2 { grid-template-columns: 1fr; }
    .sf-prods-masonry { columns: 1; }
    .sf-cats-menu { grid-template-columns: 1fr; }
}
</style>
