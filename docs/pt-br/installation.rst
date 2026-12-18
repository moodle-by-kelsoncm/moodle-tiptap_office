Instalação
==========

Requisitos
----------

- Moodle 4.5 LTS ou 5.3 LTS.
- O `editor TipTap <https://moodle-by-kelsoncm.github.io/moodle-editor_tiptap/>`_ (``editor_tiptap``) 2.0.0 ou
  posterior, instalado e ativado em **Administração do site > Plugins > Editores de texto > Gerenciar editores**.

Pelo arquivo ZIP
----------------

1. Baixe o ZIP da última versão no diretório de plugins do Moodle ou nas
   `releases do GitHub <https://github.com/moodle-by-kelsoncm/moodle-tiptap_office/releases>`_.
2. Descompacte em ``lib/editor/tiptap/plugins/office`` (no Moodle 5.1 e posteriores,
   ``public/lib/editor/tiptap/plugins/office``), ou instale em **Administração do site > Plugins > Instalar plugins**.
3. Acesse **Administração do site > Notificações** para concluir a instalação.

Com Git
-------

Na pasta do código do Moodle (``public`` no Moodle 5.1 e posteriores):

.. code-block:: bash

   git clone https://github.com/moodle-by-kelsoncm/moodle-tiptap_office.git lib/editor/tiptap/plugins/office

Depois acesse **Administração do site > Notificações**.

Atualizando a partir do editor_tiptap 2.0.0
-------------------------------------------

O ``editor_tiptap`` 2.0.0 trazia este plugin na mesma pasta. A partir da 2.0.1 ele é um plugin separado: copie-o para
``lib/editor/tiptap/plugins/office`` antes ou logo depois de atualizar o editor. O componente é o mesmo, então a
atualização mantém as configurações.
