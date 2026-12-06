#!/usr/bin/env python3
"""
Wixnova v2 — Elementor data generator (dev tool, NOT part of the theme zip).

Single source of truth for every Elementor layout in the theme. It emits:
  1. wixnova/inc/elementor-data.php — PHP helpers + page/library layouts
     (demo importer calls these; widget IDs are generated fresh per import)
  2. wixnova/assets/elementor-templates/*.json — Elementor template export
     files (Templates > Saved Templates > Import), same layouts.

Re-run after changing LAYOUTS / LIBRARY:
  python3 tools/generate-elementor-data.py

Layouts use ONLY widget types registered in inc/elementor.php plus the
Elementor core widgets 'heading' and 'text-editor' (free) in the Header
template. All copy is the real wixnova.com copy from
wixnova/assets/data/wixnova-data.json — nothing invented.
"""
import json
import os
import random
import string

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
THEME = os.path.join(ROOT, "wixnova")
TEMPLATES_DIR = os.path.join(THEME, "assets", "elementor-templates")

random.seed(42)


def new_id():
    return "".join(random.choice(string.ascii_lowercase + string.digits) for _ in range(7))


# ---------------------------------------------------------------- layouts
# section = {"bg": "#E8EBDD"|None, "columns": [[(widget, settings), ...], ...]}
def S(*widgets, bg=None):
    return {"bg": bg, "columns": [[w for w in widgets]]}


def S3(c1, c2, c3, bg=None):
    return {"bg": bg, "columns": [[c1], [c2], [c3]], "widths": [25, 50, 25]}


INTRO = ("From stunning websites and immersive brand identities to AI-powered "
         "marketing and paid advertising \u2014 Wixnova delivers scalable digital "
         "solutions engineered for compounding growth.")
FOOTER_LINE = ("A remote-first agency engineering bold brands across the universe "
               "of design, code & growth.")

HOME = [
    S(("hero_showreel", {
        "label": "Full-stack growth partner", "line1": "Design without",
        "line2": "limits.", "lead": INTRO, "showreel_source": "data",
        "primary_text": "Book a strategy call",
        "primary_url": {"url": "/contact/"},
        "secondary_text": "See capabilities",
        "secondary_url": {"url": "/services/"},
        "stickers": [
            {"text": "Full-stack growth partner", "variant": "",
             "rotate": {"unit": "deg", "size": -7}},
            {"text": "14 services \u00b7 1 team", "variant": "lime",
             "rotate": {"unit": "deg", "size": 5}},
            {"text": "0 lock-in contracts", "variant": "",
             "rotate": {"unit": "deg", "size": -4}},
        ],
    })),
    S(("stats_countup", {"source": "data"})),
    S(("marquee", {
        "band1_phrases": [{"phrase": p} for p in
                          ["Design without limits", "Build", "Grow",
                           "No lock-in", "Onboard in 48h"]],
        "band1_style": "lime", "band1_reverse": "",
        "band2_phrases": [{"phrase": p} for p in
                          ["14 services", "One seamless engagement",
                           "Senior team only", "Compounding growth"]],
        "band2_style": "ink", "band2_reverse": "yes",
    })),
    S(("client_roster", {"source": "data"})),
    S(("who_we_are", {"source": "data"})),
    S(("featured_services", {
        "label": "Capabilities", "line1": "14 services.",
        "line2": "One engagement.", "source": "data",
        "cta_text": "See all 14 services", "cta_url": {"url": "/services/"},
    })),
    S(("process_steps", {
        "label": "The process", "line1": "Onboarding to growth",
        "line2": "in 5 steps.", "source": "data",
    }), bg="#E8EBDD"),
    S(("comparison_table", {
        "label": "Why Wixnova", "line1": "Wixnova vs.",
        "line2": "the alternatives",
        "lead": ("See exactly why a Wixnova subscription outperforms hiring "
                 "in-house, managing freelancers, or working with a "
                 "traditional agency."),
        "source": "data",
    })),
    S(("work_grid", {
        "label": "Client results", "line1": "Results you",
        "line2": "can measure.", "source": "data", "layout": "grid",
        "count": 9, "show_filters": "yes",
    })),
    S(("brand_interlude", {
        "line1": "ONE BRAND.", "line2": "ALL SOLUTIONS.", "outline": "",
    })),
    S(("principles", {"source": "data"})),
    S(("reviews_stack", {
        "label": "Client reviews", "line1": "Don't take",
        "line2": "our word for it.", "source": "data", "show_rating": "yes",
    })),
    S(("video_quotes", {"source": "data"})),
    S(("team", {
        "label": "The people behind it", "line1": "Meet the",
        "line2": "leadership.", "source": "data",
    })),
    S(("stack_industries", {"source": "data"})),
    S(("pricing_plans", {
        "label": "Pricing", "line1": "Flat-monthly plans.",
        "line2": "No surprises.", "source": "data",
        "show_projects": "", "show_tabs": "",
    })),
    S(("faq_chat", {
        "label": "FAQ", "line1": "Got any", "line2": "questions?",
        "intro": ("Straight answers to the things every smart buyer wants "
                  "to know. Can\u2019t find yours? We\u2019ll reply within "
                  "a few hours."),
        "set": "general", "first_open": "yes",
    })),
]

SERVICES = [
    S(("section_heading", {
        "label": "Capabilities", "line1": "14 services.",
        "line2": "One engagement.", "align": "center",
    })),
    S(("services_grid", {"source": "data", "layout": "grid"})),
    S(("process_steps", {
        "label": "The process", "line1": "Onboarding to growth",
        "line2": "in 5 steps.", "source": "data",
    }), bg="#E8EBDD"),
    S(("stack_industries", {"source": "data"})),
    S(("team", {
        "label": "The people behind it", "line1": "Meet the",
        "line2": "leadership.", "source": "data",
    })),
    S(("comparison_table", {"source": "data"})),
    S(("pricing_plans", {
        "label": "Pricing", "line1": "Flat-monthly plans.",
        "line2": "No surprises.", "source": "data",
        "show_projects": "yes", "show_tabs": "yes",
    })),
    S(("faq_chat", {
        "label": "FAQ", "line1": "Got any", "line2": "questions?",
        "set": "services", "first_open": "yes",
    })),
    S(("marquee", {
        "band1_phrases": [{"phrase": p} for p in
                          ["Design without limits", "Build", "Grow",
                           "No lock-in", "Onboard in 48h"]],
        "band1_style": "lime", "band1_reverse": "",
        "band2_phrases": [{"phrase": p} for p in
                          ["14 services", "One seamless engagement",
                           "Senior team only", "Compounding growth"]],
        "band2_style": "ink", "band2_reverse": "yes",
    })),
]

WORK = [
    S(("section_heading", {
        "label": "Client results", "line1": "Results you",
        "line2": "can measure.", "align": "center",
    })),
    S(("work_grid", {
        "label": "Client results", "source": "data",
        "layout": "case-feature", "count": 9, "show_filters": "yes",
    })),
    S(("brand_interlude", {
        "line1": "ONE BRAND.", "line2": "ALL SOLUTIONS.", "outline": "",
    })),
    S(("reviews_stack", {"source": "data", "show_rating": "yes"})),
    S(("video_quotes", {"source": "data"})),
    S(("marquee", {
        "band1_phrases": [{"phrase": p} for p in
                          ["Design without limits", "Build", "Grow",
                           "No lock-in", "Onboard in 48h"]],
        "band1_style": "lime", "band1_reverse": "",
        "band2_phrases": [{"phrase": p} for p in
                          ["14 services", "One seamless engagement",
                           "Senior team only", "Compounding growth"]],
        "band2_style": "ink", "band2_reverse": "yes",
    })),
]

PRICING = [
    S(("pricing_plans", {
        "label": "Pricing", "line1": "Pick a plan.",
        "line2": "Queue tickets. Ship.", "source": "data",
        "show_projects": "yes", "show_tabs": "yes",
    })),
    S(("comparison_table", {"source": "data"})),
    S(("process_steps", {
        "label": "The process", "line1": "Onboarding to growth",
        "line2": "in 5 steps.", "source": "data",
    }), bg="#E8EBDD"),
    S(("faq_chat", {
        "label": "FAQ", "line1": "Got any", "line2": "questions?",
        "set": "general", "first_open": "yes",
    })),
]

ABOUT = [
    S(("about_story", {"source": "data"})),
    S(("stats_countup", {"source": "data"})),
    S(("who_we_are", {"source": "data"})),
    S(("principles", {"source": "data"})),
    S(("team", {
        "label": "The people behind it", "line1": "Meet the",
        "line2": "leadership.", "source": "data",
    })),
    S(("stack_industries", {"source": "data"}), bg="#E8EBDD"),
    S(("reviews_stack", {"source": "data", "show_rating": "yes"})),
    S(("marquee", {
        "band1_phrases": [{"phrase": p} for p in
                          ["Design without limits", "Build", "Grow",
                           "No lock-in", "Onboard in 48h"]],
        "band1_style": "lime", "band1_reverse": "",
        "band2_phrases": [{"phrase": p} for p in
                          ["14 services", "One seamless engagement",
                           "Senior team only", "Compounding growth"]],
        "band2_style": "ink", "band2_reverse": "yes",
    })),
]

CAREERS = [
    # v2.0.17: no section_heading here — the Careers widget renders its own
    # h2 from the same data headline, so the template showed the hero twice
    # (same bug as Pricing in v2.0.12).
    S(("careers", {"source": "data", "show_jobs": "yes"})),
    S(("marquee", {
        "band1_phrases": [{"phrase": p} for p in
                          ["Design without limits", "Build", "Grow",
                           "No lock-in", "Onboard in 48h"]],
        "band1_style": "lime", "band1_reverse": "",
        "band2_phrases": [{"phrase": p} for p in
                          ["14 services", "One seamless engagement",
                           "Senior team only", "Compounding growth"]],
        "band2_style": "ink", "band2_reverse": "yes",
    })),
    S(("button_talk", {
        "text": "Introduce yourself", "url": {"url": "/contact/"},
        "variant": "lime", "size": "lg",
    })),
]

CONTACT = [
    S(("section_heading", {
        "label": "Contact", "line1": "Let's talk",
        "line2": "growth.", "align": "center",
    })),
    S(("contact_form", {
        "title": "Send us a message",
        "intro": ("Prefer email? Fill this in and we\u2019ll respond "
                  "within 24 hours."),
        "show_expect": "yes", "button_text": "Send message",
    })),
    S(("faq_chat", {
        "label": "FAQ", "line1": "Got any", "line2": "questions?",
        "set": "contact", "first_open": "yes",
    })),
]

# v2.0.14: Get an Estimate — ported from the live redesign site
# (wixnova.store/redesign/estimate/): the 3-step Project Estimate wizard
# + the monthly Package Builder, then the FAQ.
# v2.0.18: refreshed to the live page's current state (checked 2026-12-07):
# hero "Build your package." + trust stats, the widget's own heading is
# hidden (empty lines — the hero carries the H1), and the FAQ is the live
# page's own "Before You Decide." set (8 verbatim Q&As, manual items).
ESTIMATE = [
    S(("section_heading", {
        "label": "Estimate", "line1": "Build your",
        "line2": "package.",
        "lead": ("Pick a plan, add what you need, and see the cost "
                 "before you ever get on a call."),
        "align": "center",
    })),
    S(("stats_countup", {
        "source": "manual",
        "columns": 3, "columns_tablet": 3, "columns_mobile": 1,
        "stats": [
            {"value": 0, "suffix": "", "label": "Lock-in contracts"},
            {"value": 48, "suffix": "h", "label": "Onboarding time"},
            {"value": 14, "suffix": "d", "label": "Notice to pause"},
        ],
    })),
    S(("estimate_calculator", {
        "line1": "", "line2": "", "lead": "",
    })),
    S(("faq_chat", {
        "label": "FAQ", "line1": "Before you", "line2": "decide.",
        "intro": "", "set": "manual", "first_open": "yes",
        "items": [
            {"q": "Is there a minimum contract length?",
             "a": ("No. Every Wixnova plan is month-to-month with no "
                    "lock-in contracts and no cancellation penalties. "
                    "You can upgrade, pause, or cancel at any time. "
                    "We earn your business every single month through "
                    "results — not paperwork.")},
            {"q": "How quickly can you actually get started?",
             "a": ("Extremely quickly. Once you select a plan, we "
                    "initiate our onboarding process and have your "
                    "dedicated account contact assigned, your current "
                    "digital state audited, and your 30/60/90-day growth "
                    "roadmap in place within 48 hours. Active work "
                    "begins in the same week.")},
            {"q": "What makes Wixnova different from other agencies?",
             "a": ("Three things: scope, accountability, and speed. "
                    "Most agencies specialise in one or two areas and "
                    "outsource the rest. Wixnova handles everything "
                    "in-house — design, development, SEO, paid ads, "
                    "content, and automation — under one monthly "
                    "subscription with a single point of contact. No "
                    "finger-pointing, no delays, no hidden costs.")},
            {"q": "What if I'm not happy with the work?",
             "a": ("We operate with unlimited revisions within scope "
                    "until you're completely satisfied. If something "
                    "isn't right, we fix it — no arguments, no "
                    "additional charges. Our 98% client satisfaction "
                    "rate and month-to-month model means we're always "
                    "incentivised to do great work, not just adequate "
                    "work.")},
            {"q": "Do I need to provide content and copy?",
             "a": ("No. On Growth plans and above, our team handles "
                    "all copywriting, content creation, and creative "
                    "production. We conduct a thorough onboarding to "
                    "understand your brand voice and business goals — "
                    "then we create everything. You simply review and "
                    "approve.")},
            {"q": "How does billing and payment work?",
             "a": ("Plans are billed monthly, in advance, via secure "
                    "payment link. There are no setup fees, no hidden "
                    "costs, and no surprises. Ad spend (for Meta or "
                    "Google campaigns) is billed separately directly to "
                    "your ad accounts — we manage the campaigns, you "
                    "control the budget.")},
            {"q": "Can I upgrade or change my plan later?",
             "a": ("Absolutely. You can upgrade at any time and we'll "
                    "immediately expand the scope of services. "
                    "Downgrading is equally simple — just give us "
                    "notice before your next billing date. We "
                    "accommodate your business at every stage of "
                    "growth.")},
            {"q": "What industries do you work with?",
             "a": ("We've delivered results across 22+ industries "
                    "including e-commerce, real estate, SaaS, "
                    "healthcare, education, hospitality, fitness, "
                    "legal, finance, and more. Our strategy-first "
                    "approach means we learn your industry deeply "
                    "before executing — not a one-size-fits-all "
                    "template approach.")},
        ],
    })),
]

HEADER = [
    S3(("heading", {
        "title": "WIXNOVA", "header_size": "h2", "align": "left",
    }),
        ("text-editor", {
            "editor": ('<p style="text-align:center"><a href="/services/">Services</a>'
                       ' \u00b7 <a href="/work/">Results</a> \u00b7 '
                       '<a href="/pricing/">Pricing</a> \u00b7 '
                       '<a href="/about/">About</a> \u00b7 '
                       '<a href="/careers/">Careers</a> \u00b7 '
                       '<a href="/contact/">Contact</a></p>'),
        }),
        ("button_talk", {
            "text": "Book a Call", "url": {"url": "/contact/"},
            "variant": "", "size": "",
        })),
]

FOOTER = [
    S(("footer_cta", {
        "heading": "Your growth starts now. Not later.",
        "text": ("Join ambitious businesses that chose Wixnova to build, "
                 "create, and grow. No lock-in contracts \u2014 just results."),
        "primary_text": "Book free discovery call",
        "primary_url": {"url": "/contact/"},
        "secondary_text": "View plans",
        "secondary_url": {"url": "/pricing/"},
        "email": "hello@wixnova.com", "footer_line": FOOTER_LINE,
    })),
    S(("newsletter", {
        "title": "Monthly growth notes", "placeholder": "you@company.com",
        "button_label": "Subscribe",
    })),
]

SINGLE_SERVICE = [
    S(("service_detail", {"service_id": "current"})),
    S(("faq_chat", {
        "label": "FAQ", "line1": "Got any", "line2": "questions?",
        "set": "services", "first_open": "yes",
    })),
    S(("button_talk", {
        "text": "Start with this service", "url": {"url": "/contact/"},
        "variant": "lime", "size": "lg",
    })),
]

SINGLE_WORK = [
    S(("work_detail", {})),
    S(("button_talk", {
        "text": "Get results like this", "url": {"url": "/contact/"},
        "variant": "", "size": "lg",
    })),
]

ARCHIVE_SERVICES = [
    S(("section_heading", {
        "label": "Capabilities", "line1": "14 services.",
        "line2": "One engagement.", "align": "center",
    })),
    S(("services_grid", {"source": "cpt", "layout": "grid"})),
]

ARCHIVE_WORK = [
    S(("section_heading", {
        "label": "Client results", "line1": "Results you",
        "line2": "can measure.", "align": "center",
    })),
    S(("work_grid", {
        "source": "cpt", "layout": "grid", "count": 9,
        "show_filters": "yes",
    })),
]

NOT_FOUND = [
    S(("section_heading", {
        "label": "404 \u2014 Not found", "line1": "Lost in",
        "line2": "the lime.", "align": "center",
    })),
    S(("button_talk", {
        "text": "Back home", "url": {"url": "/"}, "variant": "",
        "size": "lg",
    })),
]

PAGES = {
    "home": ("Home", HOME),
    "services": ("Services", SERVICES),
    "work": ("Work", WORK),
    "pricing": ("Pricing", PRICING),
    "about": ("About", ABOUT),
    "careers": ("Careers", CAREERS),
    "contact": ("Contact", CONTACT),
    "estimate": ("Get an Estimate", ESTIMATE),
}

LIBRARY = {
    "header": ("Wixnova Header", "header", HEADER),
    "footer": ("Wixnova Footer", "footer", FOOTER),
    "single-service": ("Wixnova Single Service", "single", SINGLE_SERVICE),
    "single-work": ("Wixnova Single Work", "single", SINGLE_WORK),
    "archive-services": ("Wixnova Archive Services", "archive", ARCHIVE_SERVICES),
    "archive-work": ("Wixnova Archive Work", "archive", ARCHIVE_WORK),
    "not-found": ("Wixnova 404", "error-404", NOT_FOUND),
}


# ---------------------------------------------------------------- emitters
def php_str(s):
    return "'" + s.replace("\\", "\\\\").replace("'", "\\'") + "'"


def php_value(v, ind=0):
    pad = "    " * ind
    if isinstance(v, bool):
        return "true" if v else "false"
    if isinstance(v, int):
        return str(v)
    if isinstance(v, str):
        return php_str(v)
    if isinstance(v, list):
        if not v:
            return "array()"
        inner = ",\n".join(
            pad + "    " + php_value(x, ind + 1) for x in v)
        return "array(\n" + inner + ",\n" + pad + ")"
    if isinstance(v, dict):
        if not v:
            return "array()"
        parts = []
        for k, val in v.items():
            parts.append(pad + "    " + php_str(str(k)) + " => " +
                         php_value(val, ind + 1))
        return "array(\n" + ",\n".join(parts) + ",\n" + pad + ")"
    raise TypeError(repr(v))


def php_widget_call(wtype, settings):
    return "wixnova_el_widget( " + php_str(wtype) + ", " + \
        php_value(settings, 3) + " )"


def php_section_call(section):
    cols = section["columns"]
    widths = section.get("widths") or [100 // len(cols)] * len(cols)
    col_calls = []
    for col, width in zip(cols, widths):
        widgets = ",\n".join(
            "                    " + php_widget_call(t, s)
            for (t, s) in col)
        col_calls.append(
            "            wixnova_el_column( array(\n" + widgets +
            ",\n            ), " + str(width) + " )")
    bg = section.get("bg")
    if bg:
        settings = ("array( 'background_background' => 'classic', "
                    "'background_color' => '" + bg + "' )")
    else:
        settings = "array()"
    return ("wixnova_el_section( array(\n" + ",\n".join(col_calls) +
            ",\n        ), " + settings + " )")


def build_elements(layout, idgen):
    """Elementor _elementor_data structure (for the JSON exports)."""
    out = []
    for section in layout:
        cols = section["columns"]
        widths = section.get("widths") or [100 // len(cols)] * len(cols)
        col_els = []
        for col, width in zip(cols, widths):
            widgets = []
            for (wtype, settings) in col:
                widgets.append({
                    "id": idgen(), "elType": "widget",
                    "widgetType": wtype,
                    "settings": with_repeater_ids(settings, idgen),
                    "elements": [],
                })
            col_els.append({
                "id": idgen(), "elType": "column",
                "settings": {"_column_size": width, "_inline_size": width},
                "elements": widgets, "isInner": False,
            })
        sec_settings = {}
        if section.get("bg"):
            sec_settings = {"background_background": "classic",
                            "background_color": section["bg"]}
        out.append({
            "id": idgen(), "elType": "section", "settings": sec_settings,
            "elements": col_els, "isInner": False,
        })
    return out


def with_repeater_ids(settings, idgen):
    out = {}
    for k, v in settings.items():
        if isinstance(v, list) and v and isinstance(v[0], dict):
            out[k] = [dict({"_id": idgen()}, **item) for item in v]
        else:
            out[k] = v
    return out


def php_layout_function(name, layouts):
    """Generate wixnova_el_page_elements() / wixnova_el_library_elements()."""
    lines = []
    lines.append("function " + name + "( $key ) {")
    lines.append("    switch ( $key ) {")
    for key, layout in layouts:
        lines.append("        case " + php_str(key) + ":")
        lines.append("            return array(")
        for section in layout:
            lines.append("                " + php_section_call(section) + ",")
        lines.append("            );")
    lines.append("        default:")
    lines.append("            return array();")
    lines.append("    }")
    lines.append("}")
    return "\n".join(lines)


PHP_PREAMBLE = """<?php
/**
 * Elementor data layer (v2 — Elementor-first).
 * Builds real Elementor pages (_elementor_data) from the registered
 * Wixnova widgets, and Elementor Library templates (header, footer,
 * singles, archives, 404). Layouts are generated from a single spec by
 * tools/generate-elementor-data.py — edit the spec there and re-run it,
 * do not hand-edit the layout functions below.
 *
 * Every widget referenced here exists in inc/elementor-widgets/ and is
 * registered in inc/elementor.php. All copy is the real wixnova.com copy.
 *
 * @package Wixnova
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Unique 7-character Elementor element ID. */
function wixnova_el_id() {
    static $used = array();
    do {
        $id = strtolower( substr( str_replace( array( '+', '/', '=' ), '', base64_encode( random_bytes( 6 ) ) ), 0, 7 ) );
    } while ( isset( $used[ $id ] ) );
    $used[ $id ] = true;
    return $id;
}

/** One Elementor widget element. Repeater items get their own IDs. */
function wixnova_el_widget( $type, $settings = array() ) {
    foreach ( $settings as $key => $val ) {
        if ( is_array( $val ) && ! empty( $val ) && isset( $val[0] ) && is_array( $val[0] ) ) {
            foreach ( $val as $i => $item ) {
                $settings[ $key ][ $i ] = array_merge( array( '_id' => wixnova_el_id() ), $item );
            }
        }
    }
    return array(
        'id' => wixnova_el_id(),
        'elType' => 'widget',
        'widgetType' => $type,
        'settings' => $settings,
        'elements' => array(),
    );
}

/** One Elementor column holding widgets. */
function wixnova_el_column( $widgets, $width = 100 ) {
    return array(
        'id' => wixnova_el_id(),
        'elType' => 'column',
        'settings' => array( '_column_size' => $width, '_inline_size' => $width ),
        'elements' => $widgets,
        'isInner' => false,
    );
}

/** One Elementor section holding columns. */
function wixnova_el_section( $columns, $settings = array() ) {
    return array(
        'id' => wixnova_el_id(),
        'elType' => 'section',
        'settings' => $settings,
        'elements' => $columns,
        'isInner' => false,
    );
}

"""


def php_rest():
    return """
/** Create a real Elementor page. Returns the post ID.
 * If the page already exists its ID is returned untouched — _elementor_data
 * is NEVER overwritten, so re-running the import can never wipe edits made
 * in Elementor (v2.0.2 hardening; the old code refreshed existing pages). */
function wixnova_create_elementor_page( $slug, $title, $page_key ) {
    $existing = get_page_by_path( $slug, OBJECT, 'page' );
    if ( $existing ) {
        return $existing->ID;
    }
    $elements = wixnova_el_page_elements( $page_key );
    if ( ! $elements ) {
        return 0;
    }
    $args = array(
        'post_type' => 'page',
        'post_title' => $title,
        'post_status' => 'publish',
        'post_content' => '',
        'post_name' => $slug,
    );
    $id = wp_insert_post( $args );
    if ( ! $id || is_wp_error( $id ) ) {
        return 0;
    }
    update_post_meta( $id, '_elementor_edit_mode', 'builder' );
    update_post_meta( $id, '_elementor_template_type', 'wp-page' );
    update_post_meta( $id, '_elementor_data', wp_json_encode( $elements ) );
    update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
    // Full-width theme header/footer (NOT blank canvas): the theme header
    // renders the Elementor header location first and falls back to the
    // Wixnova header, so the page never loses its header/footer.
    update_post_meta( $id, '_wp_page_template', 'elementor_header_footer' );
    return $id;
}

/** Create an Elementor Library template. Returns the post ID.
 * As with pages, an existing template is returned untouched — its
 * _elementor_data is never overwritten (v2.0.2). */
function wixnova_create_library_template( $slug, $title, $type, $template_key ) {
    $existing = get_page_by_path( $slug, OBJECT, 'elementor_library' );
    if ( $existing ) {
        return $existing->ID;
    }
    $elements = wixnova_el_library_elements( $template_key );
    if ( ! $elements ) {
        return 0;
    }
    $args = array(
        'post_type' => 'elementor_library',
        'post_title' => $title,
        'post_status' => 'publish',
        'post_content' => '',
        'post_name' => $slug,
    );
    $id = wp_insert_post( $args );
    if ( ! $id || is_wp_error( $id ) ) {
        return 0;
    }
    update_post_meta( $id, '_elementor_edit_mode', 'builder' );
    update_post_meta( $id, '_elementor_template_type', $type );
    update_post_meta( $id, '_elementor_data', wp_json_encode( $elements ) );
    update_post_meta( $id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
    update_post_meta( $id, '_wp_page_template', 'elementor_canvas' );
    wixnova_el_apply_template_conditions( $id, $type, $template_key );
    return $id;
}

/**
 * Try to assign Theme Builder conditions (Elementor Pro). Conditions are
 * stored in the _elementor_conditions post meta; if Pro is not active the
 * meta is harmless and the README documents the 2-click manual assignment
 * (Templates > Theme Builder > Header/Footer > Add Condition: Entire Site).
 */
function wixnova_el_apply_template_conditions( $post_id, $type, $template_key ) {
    $conditions = array();
    if ( 'header' === $type || 'footer' === $type ) {
        $conditions = array( 'include/entire_site' );
    } elseif ( 'single' === $type && 'single-service' === $template_key ) {
        $conditions = array( 'include/singular/service' );
    } elseif ( 'single' === $type && 'single-work' === $template_key ) {
        $conditions = array( 'include/singular/work' );
    } elseif ( 'archive' === $type && 'archive-services' === $template_key ) {
        $conditions = array( 'include/archive/service_category', 'include/archive/service' );
    } elseif ( 'archive' === $type && 'archive-work' === $template_key ) {
        $conditions = array( 'include/archive/work_category', 'include/archive/work' );
    } elseif ( 'error-404' === $type ) {
        $conditions = array( 'include/error-404' );
    }
    if ( $conditions ) {
        update_post_meta( $post_id, '_elementor_conditions', $conditions );
    }
    // Elementor Pro's conditions manager reads the same _elementor_conditions
    // meta, so no direct API call is needed here.
}

/** Elementor template-export format for one layout (for the JSON files). */
function wixnova_el_export( $title, $type, $elements ) {
    return array(
        'version' => '0.4',
        'title' => $title,
        'type' => $type,
        'content' => $elements,
        'page_settings' => array( 'hide_title' => 'yes' ),
    );
}
"""


def main():
    page_layouts = [(k, v[1]) for k, v in PAGES.items()]
    lib_layouts = [(k, v[2]) for k, v in LIBRARY.items()]

    php = PHP_PREAMBLE
    php += php_layout_function("wixnova_el_page_elements", page_layouts)
    php += "\n\n"
    php += php_layout_function("wixnova_el_library_elements", lib_layouts)
    php += php_rest()

    php_path = os.path.join(THEME, "inc", "elementor-data.php")
    with open(php_path, "w", encoding="utf-8") as f:
        f.write(php)
    print("wrote", php_path, len(php), "bytes")

    os.makedirs(TEMPLATES_DIR, exist_ok=True)
    for key, (title, layout) in PAGES.items():
        data = {
            "version": "0.4",
            "title": "Wixnova — " + title,
            "type": "page",
            "content": build_elements(layout, new_id),
            "page_settings": {"hide_title": "yes"},
        }
        path = os.path.join(TEMPLATES_DIR, key + ".json")
        with open(path, "w", encoding="utf-8") as f:
            json.dump(data, f, ensure_ascii=False, indent=2)
        print("wrote", path)
    for key, (title, ttype, layout) in LIBRARY.items():
        data = {
            "version": "0.4",
            "title": title,
            "type": ttype,
            "content": build_elements(layout, new_id),
            "page_settings": {"hide_title": "yes"},
        }
        path = os.path.join(TEMPLATES_DIR, key + ".json")
        with open(path, "w", encoding="utf-8") as f:
            json.dump(data, f, ensure_ascii=False, indent=2)
        print("wrote", path)


if __name__ == "__main__":
    main()
