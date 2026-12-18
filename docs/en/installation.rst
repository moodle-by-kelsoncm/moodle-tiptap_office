Installation
============

Requirements
------------

- Moodle 4.5 LTS or 5.3 LTS.
- The `TipTap editor <https://moodle-by-kelsoncm.github.io/moodle-editor_tiptap/>`_ (``editor_tiptap``) 2.0.0 or
  later, installed and enabled in **Site administration > Plugins > Text editors > Manage editors**.

From the ZIP file
-----------------

1. Download the ZIP of the latest release from the Moodle plugins directory or from
   `GitHub releases <https://github.com/moodle-by-kelsoncm/moodle-tiptap_office/releases>`_.
2. Unzip it into ``lib/editor/tiptap/plugins/office`` (on Moodle 5.1 and later,
   ``public/lib/editor/tiptap/plugins/office``), or install it in **Site administration > Plugins > Install plugins**.
3. Visit **Site administration > Notifications** to finish the installation.

With Git
--------

From the Moodle code folder (``public`` on Moodle 5.1 and later):

.. code-block:: bash

   git clone https://github.com/moodle-by-kelsoncm/moodle-tiptap_office.git lib/editor/tiptap/plugins/office

Then visit **Site administration > Notifications**.

Upgrading from editor_tiptap 2.0.0
----------------------------------

``editor_tiptap`` 2.0.0 shipped this plugin in the same folder. From 2.0.1 it is a separate plugin: copy it to
``lib/editor/tiptap/plugins/office`` before or right after upgrading the editor. The component is the same, so the
upgrade keeps its settings.
