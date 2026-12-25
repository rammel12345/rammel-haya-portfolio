# Interface design

| Token     | Light   | Dark    |
| --------- | ------- | ------- |
| Page      | #FFFFFF | #0A0A0A |
| Surface   | #F4F4F5 | #171717 |
| Rule      | #E4E4E7 | #262626 |
| Primary   | #18181B | #FAFAFA |
| Secondary | #71717A | #A3A3A3 |

Inter Variable ships locally. A narrow monospace label, large closely spaced name and grayscale portrait anchor the opening. The content width caps at 1140 px. Thin rules divide sections. The project grid switches to an optional compact list. Each work item opens a dedicated detail page. The original screenshot uses the original file. Missing images use abstract curves marked Placeholder.

On phones, navigation opens below the header. The portrait precedes the introduction. Experience rows stack and cards use one column. The admin uses the kit's drawer through tablet widths, visible status text, search and filters. Selecting a destination dismisses the drawer. Native delete confirmation supports cancel. FormKit focuses the first invalid field. Saving, sending, deleting, empty results and validation have explicit states. The owner receives success toasts.

The starter appearance composable stores the preference in localStorage and a cookie. CSS supports keyboard outlines, scroll offsets and reduced motion. See `resources/css/portfolio.css`, `resources/css/admin.css`, `resources/js/components/ThemeToggle.vue` and the [captured views](../evidence).
