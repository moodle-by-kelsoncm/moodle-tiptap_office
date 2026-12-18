Uso
===

Ativação e ordem
----------------

O plugin fica ativado após a instalação. Ative, desative e ordene-o em
**Administração do site > Plugins > Editores de texto > Editor TipTap > Configurações gerais**, na tabela de plugins
do TipTap. O botão é acrescentado ao fim da barra escolhida ali.

Quem pode usar
--------------

O botão aparece para usuários com a capability ``tiptap/office:use`` no contexto do editor (por exemplo o curso ou a
atividade). Por padrão ela é permitida ao papel *Usuário autenticado*. Para esconder o botão, proíba a capability para
um papel ou em um contexto.

Importando um documento
-----------------------

1. Abra um formulário com um campo de texto em HTML no editor TipTap (por exemplo o conteúdo de uma página).
2. Posicione o cursor onde o documento deve entrar.
3. Clique em **Importar do Word (.docx)** e escolha um arquivo ``.docx``.
4. Revise o texto importado e salve o formulário.

O editor só é usado em campos no formato HTML. Um campo salvo em outro formato (como *Formato automático do Moodle*)
abre numa área de texto simples, sem o editor e seus botões.

O que é importado
-----------------

.. list-table::
   :header-rows: 1

   * - Mantido
     - Descartado
   * - Parágrafos e títulos (dos estilos de título do Word), negrito, itálico, sublinhado, listas com marcadores e
       numeradas, tabelas, links, imagens
     - Fontes, cores, tamanhos, layout de página, cabeçalhos e rodapés, comentários e controle de alterações

As imagens são embutidas no texto como data URIs. Imagens grandes deixam o texto grande: prefira redimensioná-las no
Word antes de importar, ou substitua-as por imagens do seletor de arquivos.

Só arquivos ``.docx`` são aceitos. Salve arquivos ``.doc`` antigos como ``.docx`` no Word antes.

Privacidade
-----------

O documento é lido e convertido no navegador e nunca é enviado pelo plugin. O servidor só recebe o texto do campo ao
salvar o formulário. O plugin não armazena dados pessoais.
