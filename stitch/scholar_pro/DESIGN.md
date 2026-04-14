# Design System Strategy: Academic Prestige & Premium SaaS

## 1. Overview & Creative North Star: "The Digital Curator"
The Creative North Star for this design system is **"The Digital Curator."** In the realm of high-end EdTech, the interface should not just display data; it should curate a focused, academic environment. We move away from the "busy" utility of traditional dashboards toward a "Gallery" aesthetic—where information is treated as art, and whitespace is a functional tool for cognitive clarity.

To break the "standard template" feel, we employ **Intentional Asymmetry**. Dashboards should not be a rigid 12-column grid of equal-sized boxes. Instead, use wide-spanning editorial headers juxtaposed with compact, high-density data modules. This contrast creates a rhythm that feels custom-built and authoritative.

---

### 2. Colors & Tonal Depth
This system relies on a sophisticated palette that balances deep academic tones with vibrant interactive accents.

#### The "No-Line" Rule
**Borders are an admission of failure in layout.** To achieve a high-end feel, 1px solid borders for sectioning are strictly prohibited. Boundaries must be defined through background color shifts:
*   A **surface-container-low** section sitting on a **surface** background.
*   A **surface-container-highest** sidebar against a **surface-bright** main stage.

#### Surface Hierarchy & Nesting
Treat the UI as a series of physical layers. Use the surface tiers to create depth:
*   **Base Layer:** `surface` (#f9f9fe)
*   **Secondary Sections:** `surface-container-low` (#f3f3f8)
*   **Interactive Cards:** `surface-container-lowest` (#ffffff)
*   **Active Overlays:** `surface-container-high` (#e7e8ed)

#### The "Glass & Gradient" Rule
To inject "soul" into the SaaS framework, use subtle linear gradients for CTAs (transitioning from `primary` to `primary_container`). For floating modals or navigation overlays, apply a **Backdrop Blur** (12px–20px) to semi-transparent surface colors to create a "frosted glass" effect, allowing the vibrant academic charts to bleed through softly.

---

### 3. Typography: Editorial Authority
We pair the geometric precision of **Manrope** for displays with the clinical legibility of **Inter** for data.

*   **Display & Headlines (Manrope):** Use `display-lg` and `headline-md` to create editorial moments. These should be set with tighter letter-spacing (-0.02em) to feel premium and "tight."
*   **Body & Labels (Inter):** Use `body-md` for standard prose. For metadata and dense table data, `label-md` provides a technical, precise feel.
*   **Hierarchy Tip:** Never use a medium-weight font when a regular-weight font with a larger size or a bold-weight font with a smaller size can achieve the same hierarchy. This creates more "character" in the type scale.

---

### 4. Elevation & Depth: Tonal Layering
Traditional drop shadows are too "software-like." We use **Ambient Shadows** and **Tonal Stacking**.

*   **The Layering Principle:** Place a `surface-container-lowest` (pure white) card on a `surface-container-low` background. The slight shift in hex value creates a soft, natural lift.
*   **Ambient Shadows:** If a card must "float" (e.g., a hovered state), use a shadow color tinted with the primary brand: `rgba(0, 53, 95, 0.06)` with a 30px blur and 10px Y-offset.
*   **The Ghost Border:** If accessibility requires a stroke (e.g., in high-contrast modes), use the `outline_variant` token at **15% opacity**. It should be felt, not seen.

---

### 5. Components: Precision Academic Modules

#### Elegant Data Tables
*   **Structure:** No vertical lines. Horizontal lines are `outline_variant` at 10% opacity.
*   **Header:** Use `label-md` in `on_surface_variant` with all-caps styling and 0.05em tracking.
*   **Row State:** On hover, change background to `surface_container_low`.

#### High-End Dashboard Cards
*   **Composition:** All cards use `surface-container-lowest` background and `xl` (0.75rem) corner radius.
*   **Padding:** Generous internal padding (24px to 32px) to allow content to breathe.
*   **Visual Interest:** Use a 4px vertical accent bar on the left side of cards using the `secondary` color to denote "Active" or "Priority" items.

#### Buttons & Interaction
*   **Primary:** `primary` background with `on_primary` text. Use a subtle 2px bottom-weighted inner shadow to give a "pressed" tactile feel.
*   **Secondary:** `surface_container_high` background. No border.
*   **Input Fields:** Use `surface_container_low` for the input track. Upon focus, transition the background to `surface_container_lowest` and apply a 2px `primary` ghost-border (20% opacity).

#### Vibrant Charts (The "EdTech" Pulse)
*   Charts should utilize the `tertiary` (#003b32) and `secondary` (#2d4add) ranges.
*   Use **Area Charts** with a 10% opacity gradient fill that matches the stroke color. This creates a "glow" effect that feels modern and high-energy.

---

### 6. Do’s and Don’ts

#### Do:
*   **Do** use `surface-container-highest` for side navigation to create a clear "anchor" for the eyes.
*   **Do** use `headline-sm` for card titles to maintain an editorial, "published" look.
*   **Do** utilize the `9999px` (full) roundedness scale for "Status Chips" (e.g., 'Enrolled', 'Pending') to contrast against the `xl` card corners.

#### Don’t:
*   **Don’t** use pure black (#000000) for text. Always use `on_surface` or `on_surface_variant` for a softer, more sophisticated gray-blue.
*   **Don’t** use "Card-in-Card" layouts with borders. If you must nest, use a color shift (e.g., a `surface_container` card inside a `surface_container_low` section).
*   **Don’t** use standard blue for links. Use the `secondary` (#2d4add) for a more vibrant, "Royal" academic blue.