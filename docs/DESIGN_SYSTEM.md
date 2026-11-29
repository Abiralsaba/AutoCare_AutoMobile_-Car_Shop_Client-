# Auto Care design system

## Reference review

- **Japan Parts Bangladesh** places OEM and vehicle search in the storefront header, then uses a red navigation band and two hero actions. Its mobile view compresses commerce controls into a compact bar. Auto Care uses prominent global search, three browse paths, and a separate vehicle finder. Desktop and mobile inspected in Chrome at 1440 and 390 px. [Japan Parts Bangladesh](https://www.japanparts.com.bd/)
- **Auto Sprint** puts workshop bookings and enquiries at the top of its service-led experience. Its mobile hero keeps those actions available immediately. Desktop and mobile inspected in Chrome. [Auto Sprint](https://autosprint.bd/)
- **Auto Studio** presents the company and contact details independently from its shopping experience. **R44 Performance** and **ECS Tuning** provided secondary examples of parts-first search and vehicle selection. [Auto Studio](https://autostudiobd.com/about), [R44 Performance](https://r44performance.com/), [ECS Tuning](https://www.ecstuning.com/)

## Design tokens and interactions

| Token | Value | Purpose |
| --- | --- | --- |
| Crimson | `#D3142C` | Primary buttons and interactive accents |
| Deep crimson | `#B70D25` | Hover states |
| Hero crimson | `#FF334C` | Display type on dark imagery |
| Graphite | `#151518` | Text, utility background, and dark panels |
| Surface | `#F6F6F7` | Secondary fields and panels |
| Body | Manrope | UI and copy |
| Display | Barlow Condensed | Editorial headlines |

Desktop uses disclosure navigation with keyboard focus, Escape and outside-click handling. The mobile header has a native dialog drawer. Hover cues use short transforms. Entrances use opacity and position with a reduced-motion override. The comparison control loads only for published projects with both image stages. Main photographs are WebP, with a portrait crop for smaller displays.

## Imagery and logo

The original business logo and authentic facility photography are pending. The header and footer accept the same untouched logo through `AUTOCARE_LOGO`. They currently render the business name as text.

The homepage hero and homepage workshop teaser use licensed development photography recorded in `config/storefront.php`. The workshop teaser has an on-page illustrative caption. Neither image depicts a verified Auto Care vehicle, project or facility.

| Asset | File | Generation prompt summary |
| --- | --- | --- |
| Homepage photo | `public/images/storefront/hero.webp`, `public/images/storefront/hero-small.webp` | Licensed dark automotive photograph with responsive WebP derivative. |
| Workshop teaser | `public/images/storefront/workshop.webp` | Licensed mechanic photograph, labeled as illustrative on the page. |

## Black and red workshop refresh

The full workshop area uses a black base and graphite panels, with predominantly crimson controls and visible keyboard focus. The landing page uses a two-line masked hero reveal, a settling image zoom, staggered service and appointment motion, and an animated scan and selection band on the illustrated vehicle. Pointer movement gives the diagram depth. On touch, a selected point brings its related panel into view. The native disclosure panels operate with or without JavaScript, and reduced motion disables the transitions.

The built-in imagegen tool produced these additional development illustrations. The hero has a dedicated mobile crop, and the vehicle diagram is lazy-loaded and labeled as illustrative.

- `public/images/workshop-hero.webp`
- `public/images/workshop-hero-mobile.webp`
- `public/images/workshop-breakdown.webp`

**Workshop hero prompt**

> High-end cinematic automotive editorial photograph for the hero of Auto Care's dark red website, landscape 3:2. One matte gunmetal Japanese-inspired performance coupé with no badges, camera extremely low front three-quarter angle, nose pointing slightly left toward camera, positioned primarily in the RIGHT 64 percent, giant detailed front wheel and sharp neutral-white headlamps. Vehicle parked on floor inside a black automotive service bay, right background with evenly spaced crimson-red shop light lines along wall and ceiling, subtle soft red highlights on car curve, dark textured concrete floor, photorealistic, restrained automotive advertising photography. Keep the entire leftmost 37 percent in nearly solid matte black, free of details, car, bright lines or highlights, so website text can be placed there. Contrast and realism, rich neutral blacks and crimson only, white headlight highlights. No words, marks, interfaces, gauges, yellow, sparks, fog, persons, number plates, lens flare or logo.

**Vehicle breakdown prompt**

> Create a premium photoreal 3D-style automotive exploded-view illustration in wide LANDSCAPE proportion, at least 3:2, straight-on left-facing side profile. A contemporary unbranded dark graphite two-door performance car disassembled into clean VERTICAL layers. Top at about y=33%: floating recognizable intact dark graphite coupé outer body with hood, roof, doors, red outline on a few body edges and windows. Middle center at about y=58%: one clearly separated silver graphite powertrain and chassis frame with engine toward the left (front), suspension and exhaust pipes on the right, accurately mechanical but generalized. Lower at about y=76%: four tires clearly apart from the frame including two visible near-side wheels separated horizontally with space between. Photorealistic sculptural materials with visible silver aluminum and restrained crimson red edge lighting, professional industrial product photography, clean studio rendering. The background is a uniform near-black #08090a and completely blank, slight deep red studio glow behind the center of the chassis and only a soft shadow directly beneath the car parts. Leave 9 percent margins on sides, 8 percent at top and 7 percent at bottom, centered balanced nice hierarchy, main subject covers width well. No text, no labels, no lines connecting to labels, no arrows, no grid, no logo, no yellow, no interface, no people. Dark premium motorsport aesthetic with legible and bright silver mechanical detail so each layer is readable against black. This is a conceptual auto site illustration, with no need for educational specificity.

## Storefront visual refresh

The shop keeps the current compact shared header, a dark photographic hero and crimson actions. The category directory is deliberately calmer: centered typography, a short crimson rule, equal rounded cards and original studio packshots on one light-gray background system. Wide screens show six cards per row; the final five are centered. Intermediate and phone layouts reduce cleanly to four, three and two columns. Hover motion is limited to a short lift and small image scale, and reduced-motion settings disable transitions.

The featured product cards use a strict vertical structure: fixed media region, separate information region, aligned price and stock metadata, and no positioned content crossing the boundary. The two opt-in demo products use the same packshot family and remain explicitly labeled as samples.

### Catalogue packshot generation

The built-in image-generation tool created eleven original square product mockups in product-mockup mode. The supplied category-card reference set the art direction; the broken product-card screenshot was used only to identify layout defects. The shared prompt required a centered isolated automotive part, a soft white-to-light-gray studio gradient, a restrained contact shadow, realistic materials, consistent scale, no brand marks, no text, no watermark and no interface elements. Subject prompts covered filters, brake disc and caliper, suspension, lighting, wheels, fluids, steering, transmission, interior accessories, exterior accessories and car care. Source PNGs remain in the local generated-image library; optimized 720 px WebP derivatives are stored in `public/images/categories-v2/`.

Image provenance is listed at [Photo Credits](http://127.0.0.1:8080/photo-credits) and in [the asset configuration](../config/storefront.php).
