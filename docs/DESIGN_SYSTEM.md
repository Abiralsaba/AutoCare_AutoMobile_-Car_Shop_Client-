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

Both development photos were created with the built-in imagegen tool. The workshop photo has an on-page illustrative caption. Neither image depicts a verified Auto Care vehicle, project or facility.

| Asset | File | Generation prompt summary |
| --- | --- | --- |
| Homepage photo | `public/images/autocare-hero.webp`, `autocare-hero-mobile.webp` | Cinematic unbranded gunmetal Japanese-style coupe to the right in a dark service bay, white headlamps and crimson shop-light strips, with dark space for HTML copy. |
| Workshop photo | `public/images/autocare-workshop.webp` | Photorealistic dark gray car on a lift in a graphite workshop with crimson posts and white overhead lights. |

### Image generation prompts

**Homepage**

> Create one landscape cinematic automotive advertising photograph for an original Dhaka automotive parts and workshop website, widescreen 3:2. At night inside a refined dark concrete service bay, show an unbranded gunmetal Japanese-style performance coupe front three-quarter, camera low, front facing slightly to viewer's left; put the whole car primarily on the RIGHT 65% of frame, car body spanning x=38% to x=97%, with cold white headlight signatures and sharp brushed reflections, a pair of crimson rectangular shop light strips behind it and dark graphite walls. Leave the LEFTMOST 33% extremely dark, uncluttered for real HTML heading overlay. Realistic lens, crisp upscale editorial photo, clean environment, dark charcoal/red/white palette, restrained red rim lighting with no yellow, no text, no logos, no human, no fake lettering. Use a broad horizontal framing with headlamps around 57% height.

**Workshop**

> Landscape 3:2 photographic editorial image for a premium automotive repair workshop website. Low angle side view of the front three-quarter of a dark gray performance car safely raised a little on a two-post workshop lift in a clean dark charcoal car repair bay. Crimson red lift posts, soft white rectangular overhead shop luminaires, authentic shop tools in soft background, restrained dark contrast. Car centered and clearly recognizable. No mechanics, no letters, badges, watermark or logos, no yellow. This is illustrative, not an image of a named company facility.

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

The shop uses a compact charcoal header, a warm paper hero with editorial automotive photography, and crimson actions. The homepage uses photographic category cards and a dark workshop feature. A subtle hero entrance, section reveals and image zooms give the page motion.

The category rail moves right to left while visible. It pauses while visitors interact with the cards. Arrow buttons work independently of autoplay, and the expanded grid displays all eleven current categories. Reduced-motion settings disable autoplay and entrance animations. Category thumbnails are illustrative, with individual file credits and licensing at [Photo Credits](http://127.0.0.1:8080/photo-credits) and in [the asset configuration](../config/storefront.php).
