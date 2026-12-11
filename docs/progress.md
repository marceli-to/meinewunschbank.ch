# Progress

Running notes on where the site stands. Newest first; how things work lives in
`README.md`.

## Done

- **2026-12-11 — New testimonial photo.** Roland Rüetschli's photo replaced
  with the agency's `RBW_Jubilaeum_Webseite_Testimonials_V02.jpg`, same
  filename and size, so the content and crop are unchanged. Needs uploading to
  staging (see below).
- **2026-12-09 — Brunch time.** 9.30 at the Tissot Velodrome, as the agency
  asked.

- **2026-12-08 — Checked against the V2 doc, agency feedback.** The site was
  compared with `RBW_Texte_Website_V2.docx`: Sylvia Stocker links to her
  LinkedIn, the footer's legal link is the doc's single «Rechtliches,
  Datenschutz und Impressum» to Raiffeisen's disclaimer (new window), the
  copyright reads «© 2027», and the invented «Roboter zum Anfassen» subheading
  is gone. Agency feedback: the Wunschbank key visual (Solothurn old town) on
  Herzenswünsche and in both homepage Herzenswünsche teasers, Roland Rüetschli
  as the only testimonial (arrows hide with one slide), the new Businessdialog
  note in a box at body size with less padding than the full-width notice box,
  and the notice box text at full width. Images now honour an asset's focal
  point (`focus` in `.meta`), which keeps the bench in the portrait key
  visual's landscape crops. Staging is up to date, assets included.

- **2026-12-03 — Client texts V2 (`RBW_Texte_Website_V2.docx`).** New pages
  Businessdialog, Spielplatz, Genossenschaftsfest (Brunch and Konzert as
  sections, per the doc's comment) and Jubiläumszins, built from four new
  blocks: `page_intro`, `text_media` (with Datum/Zeit/Ort facts), `images`,
  `notice`. Navigation follows the doc's sitemap; Wunschglacé, Jubiläumsbrunch
  and Jubiläumskonzert are unpublished drafts. Home: five Geschäftsstellen in the
  CTA, Termingeld teaser, «Rückblicke» hidden (client's wish), history lead from
  the doc. Herzenswünsche: struck sentences removed, January grid text, dummy
  wish tiles taken out. Full Teilnahmebedingungen, «Printmedien» in the consent,
  confirmation mail text, real social links, raiffeisen.ch in the footer. The
  client wants the lorem ipsum visible online so the owners deliver.
  Polish after review: the page intro's rule has equal space above and below,
  `text_media` splits 6/6 on the intro's gutter, the intro title centres only
  over two columns, and teaser cards line up their «mehr erfahren» (Swiper's
  CSS was overriding the slides' `h-auto`, now `h-auto!`).

- **2026-11-20 — Timeline from the final doc.** The client had sent the wrong
  doc. The 17 milestones now follow `RBW_Geschichte_Website_19112026_final.docx`;
  the photos it adds were taken from the doc itself (some are small, e.g. the
  1907 note at 191px, turned upright). The doc's captions, credits included,
  are the alt texts, not shown on the page. An «uncropped» toggle fits graphics
  and the 1994 photo whole into the square; photos zoom on hover. The milestones heading is back to
  «Meilensteine aus 125 Jahren»; the merger tree carries the «Seit 1902…» title
  and lead, both editable on the block.
- **2026-11-19 — History timeline.** The homepage `milestones` block carries
  the 13 entries from the client's `RBW_Geschichte_Website.docx`, with the
  doc's heading and intro. Eight of Sara's photos are matched by year and sit in
  `public/assets/geschichte/` (alt texts in `.meta/`). Slides without a photo
  show an empty linen square, text below as on every other slide.
- **2026-11-12/13 — Homepage animation.** Transparent 125 animation on a
  crimson band drawn by CSS, bled to the window edges.
- **2026-10-20 — Client text changes.** Jubiläumsgala dropped (won't be
  communicated); photo note moved from the form into step 1.
- **2026-10-19 — Indexing.** `robots.txt` per environment, `noindex` outside
  production.
- **2026-10-09 — Wish form and mail.** Confirmation mail to visitors,
  Turnstile, queue drained from cron, `mail:test`, mail styling.
- **Earlier** — site build, fonts, logo, scroll reveals, menu, wish form.

## Open

### Waiting on the client

- **Texts still lorem ipsum** (client said 14.12.): Jubiläums-Termingeld-Aktion
  (home teaser and page), Jubiläumsbrunch, Jubiläumskonzert.
- **Images**: Chantierwiese visualisation (add as second image in the `images`
  block), a better Sylvia Stocker photo.
- **Check with client**: the «Mitglied werden» link (the doc gives no URL; we use
  raiffeisen.ch/weissenstein/de/mitgliedschaft.html).
- **February**: switch the wish grid lead to the «ab Februar» text and add the
  first fulfilled wishes.

- **Timeline images**: 2023 drone shot of Langendorf (from José), a static
  «meine Wunschbank» logo for 2027, and larger originals for the small doc
  images (1900, 1907, 1986, 2000 Museumspass, 2008).
- **Global notification address** for `MAIL_NOTIFY`.

### Undecided

- The four dummy wish stories under `/herzenswuensche/…` are still published
  and in the sitemap; so are our own Impressum and Datenschutz pages, though
  the footer no longer links them.
- The Chantierwiese caption «Die Chantierwiese heute» is ours, not the doc's.
- The timeline's button «Mehr erfahren» still links to raiffeisen.ch.
- The agency gets a note on what we designed without a design (page intro,
  text with image and facts, notice box, images block).

### Staging

- Upload the new `public/assets/seiten/testimonial-roland-rueetschli.jpg`
  (replaces the old file), then `php please glide:clear`,
  `php artisan cache:clear` and `php please stache:refresh`.
- Upload `public/assets/geschichte/` (with `.meta/`, which holds the alt texts; new and renamed files and new
  alt texts on 2026-11-20), e.g.
  `rsync -avz public/assets/geschichte/ <host>:www/meinewunschbank.ch/public/assets/geschichte/`,
  then
  `php please stache:refresh`. If an earlier copy of the Solothurn photo went
  up (it was a PNG named `.jpg`), also `php please glide:clear` and
  `php artisan cache:clear`.
- Confirm where staging lives: on 2026-11-20 its domain resolved to Hostpoint
  (`sl40.web.hostpoint.ch`), not the cyon server in the notes.
- Restore `MAIL_TO` once the agency's mail test is over, and set
  `MAIL_NOTIFY`.

### Go-live

- Verify `meinewunschbank.ch` in Resend.
- Turnstile keys and `TURNSTILE_HOSTNAMES=meinewunschbank.ch`.
- Cron with PHP ≥ 8.4.1, and `php artisan migrate --force`.
- See `README.md` → Going live.

### Local

- Herd served the site with PHP 8.3 and returned a 500 error; the project needs
  PHP 8.4 or newer. It worked again later in the session.
