# Pillar Partners Website — Employee Editing Guide

This guide explains how non-technical team members can update text, images, services, menus, FAQs, forms, and language versions using the normal WordPress Dashboard and Elementor Free editor.

---

## 1. Logging In
- Open `http://localhost:10011/wp-admin/`
- Enter your local WordPress administrator username and password.

## 2. Editing Any Page in Elementor
1. In the left sidebar, click **Pages → All Pages**.
2. Notice each page has an **Arabic (`ar`)** and an **English (`en`)** version linked via the Polylang flag columns.
3. Hover over the page you want to edit and click **Edit with Elementor**.
4. Click directly on any text, heading, button, or image on the page:
   - **Headings & Paragraphs:** Edit the text in the left panel or directly inline.
   - **Images:** Click the image → click **Choose Image** in the left panel → pick or upload a file in the Media Library → click **Update / Publish**.
   - **Buttons & Links:** Click the button → update **Text** and **Link** in the left panel.
   - **Government Platforms (01–08) & FAQs:** Click the accordion/toggle block → open any item in the **Items** repeater to edit its question/title or answer, add a new item, or drag to reorder.
   - **Services Accordion Items:** Click any service row → use the **Summary Header**, **Service Overview**, **Scope & Deliverables**, and **Engagement Start, SLA & Related** tabs in the left panel to edit titles, codes, scope bullets, deliverables, SLA, or photos.
   - **Market-Entry Assessment Wizard:** Click the assessment block → edit step titles, entity routes, estimated timelines, team sizes, scope checkboxes, or WhatsApp number in the left panel.
   - **Careers Form (Preview Mode):** Click the Careers form widget on the **Join us / انضم إلينا** page to edit labels, options, or preview notices. *(Note: Careers remains preview-only and does not submit applications.)*
5. Click **Publish** (bottom/top bar) when finished.

## 3. Adding, Removing, or Reordering Sections
- Click any outer section container's six-dot handle (`⋮⋮`) to drag it up or down, duplicate it (`Right-click → Duplicate`), or delete it (`Right-click → Delete`).
- Click the `+` icon between sections to add a new Flexbox Container and drag native Elementor widgets (`Heading`, `Text Editor`, `Image`, `Button`, `Accordion`) into it.

## 4. Editing Header & Footer Navigation Menus
- Go to **Appearance → Menus**.
- Select the menu for the language you want to update:
  - **Primary Menu (AR)** / **Primary Menu (EN)** (top navigation bar)
  - **Footer Services (AR/EN)**, **Footer Sectors (AR/EN)**, **Footer Company (AR/EN)** (footer columns)
- Add, rename, reorder, or remove links and click **Save Menu**.

## 5. Viewing Consultation Requests & Updating the Form
- Go to **Fluent Forms → All Forms** to edit fields, dropdown services, or notification emails on **Pillar Consultation (AR)** (`#3`) and **Pillar Consultation (EN)** (`#4`).
- Go to **Fluent Forms → Entries** to view and export submitted consultation inquiries.
- Locally in LocalWP, outgoing emails can be previewed safely in **LocalWP → Tools → Mailpit**.

## 6. Editing SEO Titles & Descriptions
- Inside the Elementor editor or WordPress page editor, open the **Rank Math SEO** tab to update the SEO Title, Meta Description, or Social Preview for each language page.
- **Note on Store Page:** The Store page is currently set to `noindex` ("Coming soon"). When the external store launches, update the Store page link/copy in Elementor and remove `noindex` in Rank Math SEO.
