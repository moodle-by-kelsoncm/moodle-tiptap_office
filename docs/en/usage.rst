Usage
=====

Enabling and ordering
---------------------

The plugin is enabled after installation. Enable, disable and order it in
**Site administration > Plugins > Text editors > TipTap editor > General settings**, in the table of TipTap plugins.
Its button is added at the end of the toolbar chosen there.

Who can use it
--------------

The button is shown to users with the capability ``tiptap/office:use`` in the context of the editor (for example the
course or the activity). By default it is allowed for the *Authenticated user* role. To hide the button, prohibit the
capability for a role or in a context.

Importing a document
--------------------

1. Open a form with an HTML text field in the TipTap editor (for example the content of a page).
2. Place the cursor where the document should go.
3. Click **Import from Word (.docx)** and choose a ``.docx`` file.
4. Review the imported text and save the form.

The editor is used only for fields in HTML format. A field saved in another format (such as *Moodle auto-format*)
opens in a plain text area, without the editor and its buttons.

What is imported
----------------

.. list-table::
   :header-rows: 1

   * - Kept
     - Dropped
   * - Paragraphs and headings (from Word heading styles), bold, italic, underline, bulleted and numbered lists,
       tables, links, images
     - Fonts, colours, sizes, page layout, headers and footers, comments and tracked changes

Images are embedded in the text as data URIs. Large images make the text large: prefer resizing them in Word before
importing, or replace them with images from the file picker.

Only ``.docx`` files are accepted. Save older ``.doc`` files as ``.docx`` in Word first.

Privacy
-------

The document is read and converted in the browser and is never uploaded by the plugin. The server only receives the
text of the field when the form is saved. The plugin stores no personal data.
