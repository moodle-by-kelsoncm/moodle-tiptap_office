Visão geral - moodle-tiptap_office
==================================

**Importar do Word** (componente ``tiptap_office``) é um plugin do
`editor TipTap <https://moodle-by-kelsoncm.github.io/moodle-editor_tiptap/>`_ do Moodle (``editor_tiptap``). Ele
acrescenta o botão **Importar do Word (.docx)** à barra do editor: o documento escolhido é convertido em HTML no
navegador pelo `mammoth <https://github.com/mwilliamson/mammoth.js>`_ e inserido na posição do cursor. O arquivo nunca é
enviado ao servidor.

Compatível com o Moodle 4.5 LTS e 5.3 LTS, com o ``editor_tiptap`` 2.0.0 ou posterior.

.. figure:: img/import.png
   :alt: Campo de conteúdo de uma página com o editor TipTap mostrando uma aula importada do Word: título, texto em negrito, lista com marcadores e tabela.

   Uma aula escrita no Word, importada para o conteúdo de uma página do Moodle. O botão de importação é o último da
   barra.

Principais recursos
-------------------

- **Um botão**: *Importar do Word (.docx)*, acrescentado ao fim da barra escolhida pelo administrador.
- **O que é importado**: parágrafos, títulos, negrito, itálico, sublinhado, listas com marcadores e numeradas, tabelas,
  links e imagens (embutidas como data URIs). Estilos do Word sem equivalente em HTML são descartados.
- **No navegador**: o documento é lido e convertido no computador do usuário; o servidor só recebe o texto editado ao
  salvar o formulário, como qualquer texto digitado no editor.
- **Capability**: ``tiptap/office:use``, permitida a todo usuário autenticado por padrão.
- **Privacidade**: o plugin não armazena dados pessoais.

Documentação
------------

.. toctree::
   :maxdepth: 2
   :caption: Conteúdo:

   installation
   usage
