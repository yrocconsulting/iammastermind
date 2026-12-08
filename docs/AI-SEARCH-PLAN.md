# SEO and AI search plan: iammastermind.com

Method: yrocconsulting/ai-search-optimization-framework. AI systems recommend
entities they can **identify**, **disambiguate**, understand in **context** and
**trust**; structured data reduces ambiguity and consistency builds confidence.
Implementation: `wp-content/themes/iammastermind/inc/seo.php`.

## Done on the site (2026-12-08)

| Area | What changed |
|---|---|
| Spanish is indexable | Every page has a Spanish URL (`/page?lang=es`) with `hreflang` en / es / x-default. The language comes from the URL only (crawlers and page caches ignore cookies, which hid Spanish entirely and made the live EN/ES toggle unreliable). Spanish pages keep `?lang=es` on internal links; the toggle switches between the two URLs. |
| Entity graph | One connected JSON-LD `@graph` on every page: **Organization + ProfessionalService** (name variants, logo, description EN/ES, slogan, HQ address and hours from the Contact page, phone, email, areas served, languages, topics, social profiles, founder) · **Person** (Abraham Carranza, linked as founder) · **WebSite** · **WebPage** · **BreadcrumbList** · **FAQPage** (retreat FAQ: 10 Q&A; About: 3 Q&A; both languages). Replaces the original build's thin, disconnected Organization block. |
| Broken data fixed | Blog `BlogPosting` IDs pointed at `localhost:4321` (the original developer's machine); now the real URLs. |
| Canonicals | Every page declares its canonical URL; `/page/` 301-redirects to `/page`. The three Spanish blog URLs that only showed the blog index point to `/blog`. |
| Thin pages | The five "Sales page coming soon" course placeholders are `noindex` and out of the sitemap. |
| Titles / descriptions | Rewritten where the original was missing, generic or in the wrong language (Scaling For Life, Business Matrix, Mastery Lifestyle, Challenge), EN and ES. |
| Social previews | Open Graph + Twitter tags on every page (share image, locale, canonical URL). |
| Sitemap | `/wp-sitemap.xml` lists every public page in English and Spanish, including the blog articles (previously missing). The user list (which exposed the admin username) and empty category lists are gone; WordPress placeholder content deleted; author archives redirect home. |
| AI crawlers | `robots.txt` explicitly welcomes Googlebot, Bingbot, GPTBot, OAI-SearchBot, ChatGPT-User, ClaudeBot, Claude-SearchBot, PerplexityBot, Google-Extended, Applebot and others. |
| llms.txt | `/llms.txt`: plain-language summary of the entity (what it is, founder, languages, HQ, contact, profiles) and every key page with its description. |

## Prompts worth winning

The niche is narrow, so being *the* clear answer for a handful of specific prompts
beats competing on generic "life coach" queries. Group by intent; each needs a page
that answers it plainly (EN and ES) and corroboration elsewhere.

| Intent | Example prompts (EN) | Ejemplos (ES) | Page that should answer |
|---|---|---|---|
| Neuroscience + coaching | "coaching program that uses brain mapping / QEEG", "neurofeedback for executives", "what is augmented human intelligence" | "coaching con neurofeedback", "mapeo cerebral para ejecutivos" | Alexandria R&D Center (draft), blog "Beyond the Peak" |
| Retreats | "transformational retreat in the Peruvian Amazon for entrepreneurs", "neurofeedback retreat Peru", "biohacking retreat Peru" | "retiro transformacional en Perú", "retiro en la Amazonía para emprendedores" | Retreats, Immersion, FAQ, Who It's For |
| Bilingual / Latino market | "bilingual business coach in Texas", "Spanish-speaking mastermind for entrepreneurs in the US" | "coach de negocios en español en Estados Unidos", "mastermind para emprendedores latinos" | Home, Programs, About (ES versions now indexable) |
| Mastermind format | "daily morning mastermind for entrepreneurs", "online mastermind based on Think and Grow Rich" | "mastermind diario para emprendedores" | Scaling For Life / Growth Society, Business Matrix |
| Local | "business coach Lubbock", "best business mastermind in Texas" | | Contact, blog "best business mastermind… Texas" |
| Brand / trust | "Abraham Carranza", "is I AM Mastermind legit", "I AM Mastermind reviews" | | Abraham Carranza page (draft), reviews off-site |

## Content to add (needs Abraham's approval)

1. **Publish the drafts.** The Alexandria R&D Center and Abraham Carranza pages are the strongest answers for the neuroscience and brand prompts; Longevity and Speaker support authority. (Settings → I AM Mastermind → Publish new sections.)
2. **A short FAQ on each program page** answering who it's for, format and schedule, language, price and how to join. These are the exact questions assistants try to answer.
3. **Glossary / "Our method" page** defining the brand's own terms (Augmented Human Intelligence, the I AM Factor, Business Matrix, the Mastermind Principle) so assistants attribute them to I AM Mastermind.
4. **Named results:** 4–6 client stories with full names, roles and concrete outcomes (with permission). Only two short testimonials exist today, and the same two were on the old site.
5. **Spanish articles:** three Spanish blog URLs (*de-ingreso-anual-a-ingreso-mensual*, *el-poder-de-la-armonia-en-los-negocios*, *trabajar-sobre-tu-empresa-no-en-tu-empresa*) were announced but never had content; write them, or retire the URLs.
6. **Current prices in the program data:** the original build's Course markup still lists old prices and Stripe links (e.g. Scaling For Life $100). Update once the new prices and GHL checkouts are final.

## Off-site entity work (highest impact for AI answers)

Per the framework, AI confidence comes from **consistent signals across independent sources**:

- **Google Business Profile and Bing Places** for "I AM Mastermind", 13029 Quaker Ave., Lubbock, TX, phone +1 (432) 231-7313, website iammastermind.com, categories like *Business management consultant* / *Life coach*, bilingual description. Bing data feeds ChatGPT and Copilot search.
- **Google Search Console and Bing Webmaster Tools:** verify the domain and submit `https://iammastermind.com/wp-sitemap.xml`.
- **Wikidata items** for *I AM Mastermind* (organization) and *Abraham Carranza* (person), linked to each other, with official website and social profile IDs. Wikidata is a primary disambiguation source for AI systems.
- **Identical name, address, phone and description everywhere:** Instagram, Facebook, YouTube (@iammastermindofficial), Twitter/X (@MastermindIAM), LinkedIn company page (create one), GHL calendars and forms.
- **Reviews:** a GHL workflow that asks happy clients for a Google review after milestones; authentic, steady, on more than one platform.
- **Third-party mentions:** podcast guesting and other people's stages (already in the strategy); each appearance should name I AM Mastermind and link to the site. Spanish-language podcasts and media are low-competition.
- **Retire the old site:** the previous WordPress site (woocommerce-1000910-3524471.cloudwaysapps.com) is still online and indexable with older facts and prices. 301-redirect it to iammastermind.com or set it to noindex; conflicting versions of the same entity lower confidence.
- **Abraham's profiles:** add his personal LinkedIn, Instagram, YouTube and podcast pages under Settings → I AM Mastermind → *Abraham's official profiles*; they're added to his structured data automatically.

## Measuring it

- Monthly, ask the prompts above in ChatGPT, Perplexity, Gemini, Copilot and Claude (EN and ES) and log whether I AM Mastermind or Abraham is mentioned, and with what facts.
- Search Console / Bing Webmaster: impressions for Spanish URLs (new), FAQ and brand queries.
- Website analytics was removed with the old Google Analytics property; add your own (GA4 or Plausible via *Extra &lt;head&gt; code*) to see referrals from chatgpt.com, perplexity.ai, copilot.microsoft.com and gemini.google.com.
