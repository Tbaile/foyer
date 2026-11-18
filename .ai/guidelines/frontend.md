# Frontend

- Use a `@nethesis/vue-components` component or pattern for every element it covers. For an interactive element it lacks, such as a dialog or a transition, use `@headlessui/vue`, which vue-components builds on. Write custom markup only when neither fits.
- Use a `@vueuse/core` composable before writing your own logic for browser APIs, events, media queries, timers or reactive state helpers.
- Keep concerns separate: pages load data and call Inertia; components get data through props and report actions through events; reusable logic lives in composables (`resources/js/composables`) or plain functions (`resources/js/lib`).
- Test components and composables detached from pages with `vp test`, which runs Vitest in browser mode on Playwright's Chromium: render components with `vitest-browser-vue` and query them with locators. Put each test next to its file as `<Name>.test.ts`.
- The pages sit next to a sidebar, so viewport breakpoints (`lg:`) don't match the space a page has. Inside pages, lay out with container query variants (`@lg:`): the content area of `AppLayout` is the `@container`. Don't use Tailwind's `container` class.
- Nebula components that switch layout by viewport, such as the `cardBreakpoint` of `NeTable`, can't see the sidebar: it is visible from `lg` and takes 16rem.
