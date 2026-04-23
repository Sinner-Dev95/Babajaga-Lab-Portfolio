Quick Start
CDN
<script src="https://cdn.usal.dev/latest"></script>
NPM
# Install
npm install usal

# Framework-specific packages:
npm install @usal/react
npm install @usal/solid
npm install @usal/svelte
npm install @usal/vue
npm install @usal/lit
npm install @usal/angular


Framework Setup
// Installed via CDN, initializes automatically, instance in window.USAL

// React (Next.js)
import { USALProvider } from '@usal/react';
<USALProvider>{children}</USALProvider>

// Solid (SolidStart)
import { USALProvider } from '@usal/solid';
<USALProvider>{props.children}</USALProvider>

// Svelte (SvelteKit)
import { usal } from '@usal/svelte';
// USAL auto-initializes globally

// Vue (Nuxt)
import { USALPlugin } from '@usal/vue';
createApp(App).use(USALPlugin).mount('#app');
//for Nuxt
export default defineNuxtConfig({
modules: ['@usal/vue/nuxt']
//...

// Lit
import { usal } from '@usal/lit';
// USAL auto-initializes globally

// Angular
import { USALModule } from '@usal/angular';
@Component({imports: [USALModule]})
export class AppComponent
See how simple it is to use
Main animation attribute
<!-- Vanilla JS -->
<div data-usal="fade duration-500">Content</div>

<!-- React/Next.js -->
<div data-usal="fade duration-500">Content</div>

<!-- Solid/SolidStart -->
<div data-usal="fade duration-500">Content</div>

<!-- Svelte/SvelteKit -->
<div use:usal={'fade duration-500'}>Content</div>

<!-- Vue/Nuxt -->
<div v-usal="'fade duration-500'">Content</div>

<!-- Lit -->
<div ${usal('fade duration-500')}>Content</div>

<!-- Angular -->
<div usal="fade duration-500">Content</div>

API Documentation
Property Values
Available Animations
Core animation types
// Basic animations
fade, fade-u, fade-d, fade-l, fade-r
fade-ul, fade-ur, fade-dl, fade-dr

// Slide animations
slide, slide-u, slide-d, slide-l, slide-r
slide-ul, slide-ur, slide-dl, slide-dr

// Zoom in animations
zoomin, zoomin-u, zoomin-d, zoomin-l, zoomin-r
zoomin-ul, zoomin-ur, zoomin-dl, zoomin-dr

// Zoom out animations
zoomout, zoomout-u, zoomout-d, zoomout-l, zoomout-r
zoomout-ul, zoomout-ur, zoomout-dl, zoomout-dr

// Flip animations
flip, flip-u, flip-d, flip-l, flip-r
flip-ul, flip-ur, flip-dl, flip-dr
Easing Functions
Control animation acceleration
// Preset easing
linear, ease, ease-in, ease-out, ease-in-out, step-start, step-end

easing-[{value}] // Custom easing: easing-[cubic-bezier(0.4,0,0.2,1)]
// Other custom possibilities
linear(0, 0.25, 1)
steps(4, end)
Split Animations
Animate text parts individually
// Split by words
split-word

// Split by letters
split-letter

// Split by child items
split-item

// Split with custom animation
split-fade-r, split-fade-u, split-zoomin

// Split delay in milliseconds
split-delay-50, split-delay-100

// Split delay with stagger types
split-delay-50-linear
split-delay-50-center  // X/Y axes
split-delay-50-edges   // X/Y axes
split-delay-50-random
Count Animation
Animate numbers from 0 to their displayed value
// Syntax: count-[target]
// The target number must exist in the element's text content

count-[1234]     // Element must contain "1234"
count-[98.5]     // Element must contain "98.5"  
count-[42,350]   // Element must contain "42,350"

// HTML Example:
<span data-usal="count-[1000]">1000</span>
// Animates: 0 → 1000

<span data-usal="count-[4.9]">Rating: 4.9/5</span>
// Finds "4.9" and animates: 0 → 4.9
Modifiers
Animation behavior modifiers
// Duration in milliseconds
duration-500, duration-1000, duration-2000

// Delay in milliseconds
delay-200, delay-500, delay-1000

// Threshold (percentage of element visible)
threshold-10, threshold-30, threshold-50

// Blur effect
blur           // Default blur (0.625rem)
blur-2         // Custom blur (2rem)

// Behavior modifiers
once           // Run animation only once
loop / loop-{mirror/jump}   // Run animation continuously (overrides 'once') (default: mirror)
forwards       // Keep final animation state
Text Effects
Special character animations (requires split-letter)
// Effects available:
text-shimmer    // Shimmering light sweep
text-fluid      // Morphing font weight

// Must be used with split-letter:
<h1 data-usal="split-letter text-shimmer">Text</h1>

// For best results:
// - Use duration-2000 to duration-3000
// - Use split-delay-50 to split-delay-100
<h1 data-usal="split-letter text-shimmer duration-2000 split-delay-75">
  Beautiful
</h1>
Tip: For large elements (>100vh), use lower thresholds like threshold-5 or threshold-10 to ensure animations trigger properly.
Advanced
data-usal-id
Unique identifiers control animation reactivity
<!-- Automatic ID (re-animates when element is recreated) -->
<div data-usal="fade-u">Auto ID</div>

<!-- Custom ID (prevents re-animation) -->
<div data-usal="fade-u" data-usal-id="unique-element">Fixed ID</div>
Animation Tuning
Fine-tune animations with numeric values
// Syntax: {animation}-{direction}-{value1}-{value2}-{value3}

// Fade: controls movement distance
fade-40         // 40% movement (default: 15% normal, 50% split(word/letter))
fade-30-60      // X: 30%, Y: 60%

// Zoom: controls scale and movement
zoomin-30       // 30% intensity (default: 15% normal, 50% split(word/letter))
zoomin-40-60    // movement: 40%, intensity: 60%
zoomin-30-50-80 // X: 30%, Y: 50%, intensity: 80%

// Flip: controls rotation and perspective
flip-120        // 120° angle (default: 90°)
flip-90-60      // angle: 90°, perspective: 60rem (default: 25rem)
Custom Timeline
Create precise keyframe animations
// Syntax: line-[{timeline}]
// Case-insensitive, spaces/linebreaks allowed for readability

// PROPERTIES REFERENCE:
// o±value  = Opacity (0-100, auto-clamped to 0-1)
// s±value  = Scale (X and Y axes)
// sx/sy/sz = Scale individual axes
// t±value  = Translate (X only, %)
// tx/ty/tz = Translate individual axes (%)
// r±value  = Rotate (Z-axis, degrees)
// rx/ry/rz = Rotate individual axes (degrees)
// b±value  = Blur (rem, negatives become 0)
// g±value  = Glow (brightness) (%, negatives become 0)
// w±value  = Weight (font weight) (100-900, negatives become 0)
// p±value  = Perspective (rem)

// KEYFRAME BEHAVIORS:

// No pipes: FROM value TO original state
line-[o+0]                    // Opacity: 0 → 1 (original)
line-[s+0.5]                  // Scale: 0.5 → 1 (original)
line-[o+0 s+0.3 tx+50]        // Multiple: all start from values → original

// One pipe: FROM original TO value
line-[|o+50]                  // Opacity: 1 → 0.5
line-[|60s+1.5]               // At 60%: scale to 1.5, holds to 100%
line-[|o+20 s+1.5]            // Multiple: original → final values

// Multiple pipes (2+): Copies first to 0%, last to 100%
line-[|25o+30|50o+60|75o+90]
// 0%: o+30, 25%: o+30, 50%: o+60, 75%: o+90, 100%: o+90

// COMPLEX EXAMPLES:

// Multi-property animation
line-[o+0 s+0.5 tx+50 | 50 s+1.2 tx+25 | o+100 s+1 tx+0]
// 0%: opacity 0, scale 0.5, translateX 50%
// 50%: scale 1.2, translateX 25%
// 100%: opacity 1, scale 1, translateX 0

// 3D transformations (order matters!)
line-[rx+90 p+50]             // Flip X with perspective
line-[p+100 ry+180 sx+0.5]    // Perspective first, then rotate & scale

// Multi-line for readability
line-[
  o+0 sx+0.2 sy+0.2 tx+70 |
  40 o+50 sx+0.8 sy+0.8 tx+35 |
  70 o+90 sx+0.95 sy+0.95 tx+5 |
  o+100 sx+1 sy+1 tx+0
]

// Fluid Text
line-[w+100|50w+900|w+100] loop linear split-letter

// Shimmer Text
line-[o+50g+100|50o+100g+130|o+50g+100] loop linear split-letter

// Combine with modifiers
line-[o+0s+0.5] duration-2000 forwards
line-[|50s+1.5] loop
line-[rx+360] easing-[cubic-bezier(0.4,0,0.2,1)]

// IMPORTANT NOTES:
// - Transform order affects result (rotate then translate ≠ translate then rotate)
// - Don't mix general & specific (s+0.5 with sx+0.8 = conflict)
// - Duplicate properties: last value wins
// - Overrides standard animations (fade, zoomin, etc.)
JavaScript API