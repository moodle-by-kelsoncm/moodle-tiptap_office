Overview - moodle-tiptap_office
===============================

**Import from Word** (component ``tiptap_office``) is a plugin for the Moodle
`TipTap editor <https://moodle-by-kelsoncm.github.io/moodle-editor_tiptap/>`_ (``editor_tiptap``). It adds the
**Import from Word (.docx)** button to the editor toolbar: the chosen document is converted to HTML in the browser by
`mammoth <https://github.com/mwilliamson/mammoth.js>`_ and inserted at the cursor. The file is never uploaded to the
server.

Supports Moodle 4.5 LTS and 5.3 LTS, with ``editor_tiptap`` 2.0.0 or later.

.. figure:: img/import.png
   :alt: Page content field with the TipTap editor showing a lesson imported from Word: heading, bold text, a bulleted list and a table.

   A lesson written in Word, imported into the content of a Moodle page. The import button is the last one of the
   toolbar.

Key features
------------

- **One button**: *Import from Word (.docx)*, added at the end of the toolbar chosen by the administrator.
- **What is imported**: paragraphs, headings, bold, italic, underline, bulleted and numbered lists, tables, links and
  images (embedded as data URIs). Word styles that have no HTML equivalent are dropped.
- **In the browser**: the document is read and converted on the user's computer; the server only receives the edited
  text when the form is saved, as with any text typed in the editor.
- **Capability**: ``tiptap/office:use``, allowed to every authenticated user by default.
- **Privacy**: the plugin stores no personal data.

Documentation
-------------

.. toctree::
   :maxdepth: 2
   :caption: Contents:

   installation
   usage
