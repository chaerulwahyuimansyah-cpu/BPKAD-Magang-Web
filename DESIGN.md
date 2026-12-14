# Design Direction: Landing Page Pendaftaran Magang BPKAD

Direction owner: prompt redesign landing page (palet, struktur section, copy hero dan CTA).
Reading this as: public service internship landing for students, in a modern government editorial style, dial ENERGY 2 / RHYTHM 2 / MOTION 1.

## Palette (from brief, mapped to Tailwind tokens)

| Token | Value | Role |
|---|---|---|
| navy-900 | #102A43 | Hero/footer background, headings base |
| gov-600 | #1769AA | Primary blue, main buttons |
| gov-700 | #155A91 | Button hover, active states |
| accent | #38BDF8 | Single accent: rules, dots on navy, focus hints |
| paper | #F7F9FC | Page background |
| ink | #172B4D | Primary text |
| ink-soft | #64748B | Secondary text (verified 4.51:1 on paper, 4.76:1 on white) |
| border (slate-200) | #E2E8F0 | Card and divider borders |

Navy and gov scales interpolate between these anchors so existing admin and public classes keep working.

## Dials

- ENERGY 2: the hero is the one loud moment (real building photo, large headline). Everything else stays calm because a government service page must read trustworthy on a phone with poor signal.
- RHYTHM 2: sections have different jobs, so composition varies: stats strip, editorial profile split, period cards, requirements list, connected stepper, accordion, closing band. No repeated card grid template.
- MOTION 1: hover and fade-up only, disabled under prefers-reduced-motion.

## Decisions and reasons (R-31)

- Full bleed photo hero with navy gradient overlay (R-01 purpose: the building photo is the identity moment, overlay exists only for text contrast). Owner brief explicitly requested `background-image`; this overrides the R-40 preference for an `<img>` hero, mitigated by a high priority preload link in the head. Mobile positions the image at center 32% so the roof sign and entrance stay in frame.
- One accent color used on navy only (R-29, one deliberate accent): sky blue on white fails non-text contrast, so accent never carries meaning on light backgrounds.
- Profile section uses an information panel, not the hero photo again (C-3): only one verified building photo exists, repeating it in the next section adds no information.
- Period cards stay cards (R-14 exception by content): each period is a comparable unit with quota state, start and end dates; the cards differ by data (status, quota bar), not by decoration.
- Stepper lists the real 4-step process (R-05 exception by content): the steps come from the actual registration flow, not a template trio.
- FAQ answers reuse existing requirements and flow copy (R-38): no invented duration, status tracking page, or selection claim beyond what the application does.
- CTA band uses a navy to blue gradient (R-01 purpose): it separates the closing action from body sections; gradient is confined to this one band.
- Mobile is a designed state (R-03): stats become 2x2, grids stack with a tablet step, stepper becomes vertical, targets stay at least 44px.

## Content sources

- Hero photo: `storage/app/public/website/hero-gedung-bpkad.webp`, managed from admin Contents.
- All copy blocks, requirements, and FAQ items: WebsiteContent records, editable in admin.
- Contact, address, office hours: WebsiteSetting records.
- Periods, quota, counts, status: InternshipPeriod records and applicant counts. No static numbers.
