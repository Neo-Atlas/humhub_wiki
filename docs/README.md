# HumHub Wiki (Neo-Atlas fork)

Neo-Atlas maintains this fork of the [HumHub Wiki module](https://github.com/humhub/wiki). Its current upstream base is [v2.6.5](https://github.com/humhub/wiki/releases/tag/v2.6.5).

Create and edit pages with this powerful tool. Compile a collaborative knowledge base, display information and share it with your network.

## Overview

- Create individual Wikis for every Space and Profile
- Edit them with ease using our WYSIWYG editor
- Link between pages and even individual paragraphs
- Keep track on changes with a build in page history 
- Include pictures and format them on-the-fly
- Move content between Spaces

## Features added by this fork

- **Hierarchical numbering.** Readers can toggle numbering for headings within a page and, independently, for pages in the wiki overview. Administrators can set defaults for both. [Open upstream PR #357](https://github.com/humhub/wiki/pull/357)
- **Edit conflict handling.** The editor shows when someone else is editing the page. If another revision is saved in the meantime, you can keep both versions on the page for manual reconciliation or save your edits as a separate copy. [Open upstream PR #372](https://github.com/humhub/wiki/pull/372)
- **Page templates.** Create pages from reusable titles and content with placeholders such as `{{author}}` and `{{today YYYY-MM-DD}}`. Templates can also define a repeatable section that users add with **Append Content**.
- **Wiki tree editing.** Users with permission to administer pages can enable drag-and-drop reordering from **Options** in the wiki overview.
- **Revision labels.** Pages can display labels such as *Revision A* and *Revision B*. Editors can advance the label when saving or keep it for a minor change. Readers can hide minor changes in the page history. Printed pages include the print date and time.
- **Sortable tables.** Click a column heading to sort the rows and click again to reverse the order. The browser remembers the sort order for each table.
