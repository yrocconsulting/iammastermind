# Missing site media

Every image and video on iammastermind.com was served from Cloudinary accounts
owned by the previous team (`dqaq65lmd`, `dkvltwyfh`, `dafgrwsfc`). As of
2026-12-08 all of those files return "not found", so they were deleted on
Cloudinary's side. No public backup could be reached.

## How to restore

1. Get the original files from whoever ran the Cloudinary account, or from the
   original photo and video exports.
2. In WordPress, go to **Media → Add New** and upload them.
3. Each file replaces its broken Cloudinary link automatically, on every page
   and in the search data. Names only need to roughly match: case, spaces,
   dashes and Cloudinary's 6-letter code at the end are ignored, so
   `Hero Mastermind Home.mp4` matches `Hero_Mastermind_Home_iufgpb.mp4`.
4. **Tools → Site Media** shows which files are restored and which are still
   missing.

The files then live on SiteGround, so the site no longer depends on anyone
else's account.

## The 54 files

`.jpg` files with the same name as a `.mp4` are that video's poster frame. Any
still from the video works.

| File | Used on |
|---|---|
| `3-day-challenge-iam-mastermind_wt2uio.jpg` | challenge |
| `about_us_coch_mastermind_section_iqdqqc.jpg` | about |
| `Business_Mastermind_and_Coaching_for_High_Performers_kkofoa.jpg` | blog, blog/trabajar-sobre-tu-empresa-no-en-tu-empresa, blog/el-poder-de-la-armonia-en-los-negocios, blog/the-best-business-mastermind-and-coaching-for-high-performers-in-texas, … |
| `business_matrix_vesbsg.jpg` | home |
| `business_matrix_mastermind_hero_emwzsl.jpg` | programs/business-matrix |
| `Change_your_mindset_change_your_reality___I_AM_MASTERMIND_1080p_egucbc.jpg` | programs/business-matrix, programs |
| `Change_your_mindset_change_your_reality___I_AM_MASTERMIND_1080p_egucbc.mp4` | programs/business-matrix, programs |
| `Chase_your_desires_strive_for_GREATNESS___I_AM_MASTERMIND_1080p_tzajuq.jpg` | programs/business-matrix, programs |
| `Chase_your_desires_strive_for_GREATNESS___I_AM_MASTERMIND_1080p_tzajuq.mp4` | programs/business-matrix, programs |
| `cover_video_coach_mastermind_xn5o2f.jpg` | home, inc/seo.php |
| `Discovery_Call_Mastermind_xcyxb2.jpg` | retreats/apply |
| `Discovery_Call_Mastermind_xcyxb2.mp4` | retreats/apply |
| `entrevista_5_kvvprw.jpg` | programs/business-matrix, programs |
| `entrevista_5_kvvprw.mp4` | programs/business-matrix, programs |
| `event_1779887579610` | events, events/zero-point-recoding-retreat-333 |
| `event_1779895709339` | events, events/zero-point-recoding-retreat-741 |
| `events_mastermind_hero_section_cgjs3s.jpg` | events |
| `Go_after_what_you_WANT_1080p_gw7xke.jpg` | programs/business-matrix, programs |
| `Go_after_what_you_WANT_1080p_gw7xke.mp4` | programs/business-matrix, programs |
| `Hero_Mastermind_Home_iufgpb.mp4` | home |
| `hero_scalig_for_life_blueprint_iiqzrc.jpg` | programs/scaling-for-life |
| `hero_section_mastermind_aboutus_jftklt.mp4` | about |
| `iam-mastermind-ascension-retreat-immersion-journey_pd49za.jpg` | retreats/the-mastermind-immersion |
| `iammastermind-ascension-retreat-investment_qoelp8.jpg` | retreats/frequently-asked-questions, retreats/the-mastermind-immersion |
| `iammastermind_blog_julio_mas_all_del_coaching_pzwywa.jpg` | blog, blog/trabajar-sobre-tu-empresa-no-en-tu-empresa, blog/el-poder-de-la-armonia-en-los-negocios, blog/de-ingreso-anual-a-ingreso-mensual, … |
| `iammastermind-favicon_cndh7a.svg` | layouts/retreat/en.header.html, layouts/retreat/es.header.html, layouts/retreat/es.footer.html, layouts/retreat/en.footer.html, … |
| `iammastermind_retreat_homepage_ru3ktb.jpg` | retreats |
| `iammastermind_retreat_homepage_ru3ktb.mp4` | retreats |
| `iammastermind_theiuntuitive_eihi2d.jpg` | retreats/who-is-this-for |
| `iammastermind_thepioner_lhlrre.jpg` | retreats/who-is-this-for |
| `iammastermind_theresilient_tdyeqq.jpg` | retreats/who-is-this-for, home |
| `iammastermind_thestrategist_peyswj.jpg` | retreats/who-is-this-for |
| `iammastermind_thevisionary_czifen.jpg` | retreats/who-is-this-for |
| `inner_circle_teybzl.jpg` | home, inner-circle, programs |
| `inner_circle_divinity_jscf11.jpg` | home, inner-circle, programs |
| `LOGO-I-AM-MASTERMIND_rtkn2p.png` | layouts/site/en.header.html, layouts/site/es.header.html, blog/the-best-business-mastermind-and-coaching-for-high-performers-in-texas, blog/el-cambio-de-paradigma-rompiendo-tu-techo-de-ingresos, … |
| `mastermind_ascension_retreat_abraham_carranza_jarqzg.jpg` | retreats/the-mastermind-ascension |
| `mastermind_ascension_retreat_assitant_xrx5yw.jpg` | retreats, page-alexandria-research-center.php |
| `mastermind_ascension_retreat_footer_cchmn6.jpg` | layouts/retreat/es.footer.html, layouts/retreat/en.footer.html |
| `mastermind_ascension_retreat_into_the_forest_cwxxll.jpg` | retreats/the-mastermind-ascension, parts/about-evolution.php, page-longevity.php |
| `mastermind-ascension-retreat-opportunuty_alf9a2.jpg` | retreats/the-mastermind-immersion |
| `mastermind_ascension_retreat_protocol_oej7bn.jpg` | retreats, page-alexandria-research-center.php |
| `mastermind-ascension-retreat-who-its-for_xmc8w7.jpg` | retreats/who-is-this-for |
| `mastermind-ascension-retreat-who-its-for_xmc8w7.mp4` | retreats/who-is-this-for |
| `mastermind_coach_abraham_carranza_event_rng2ap.jpg` | home, page-speaker.php, page-abraham-carranza.php, inc/seo.php |
| `mastermind_programs_coaching_nlkn4a.mp4` | programs |
| `mastery_lifestyle_ckjvmr.jpg` | home |
| `mastery_lifestyle_mastermind_hero_wtgj5f.jpg` | programs/mastery-lifestyle |
| `our_history_mastermind_qqhfbu.jpg` | about |
| `Peruvian_Amazon_aerial_view_fog_20260925191552_es2ip5.jpg` | retreats, parts/home-longevity.php, page-longevity.php |
| `scalig_for_life_gxntnl.jpg` | home, programs, parts/home-doors.php |
| `scaling_for_life_iam_mastermind_section_ml6sjx.jpg` | programs/scaling-for-life |
| `Step_out_of_your_own_way_and_start_WINNING___I_AM_MASTERMIND_1080p_ay4jh4.jpg` | programs/business-matrix, programs |
| `Step_out_of_your_own_way_and_start_WINNING___I_AM_MASTERMIND_1080p_ay4jh4.mp4` | programs/business-matrix, programs |
