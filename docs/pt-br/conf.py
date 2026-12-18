import moodle_docs_theme

project = "moodle-tiptap_office"
copyright = "2026, Kelson da Costa Medeiros"
author = "Kelson da Costa Medeiros"
release = "2.2.0"

extensions = [
    "sphinx.ext.githubpages",
    "moodle_docs_theme",
]

templates_path = []
exclude_patterns = ["_build", "Thumbs.db", ".DS_Store"]

language = "pt_BR"

html_theme = "moodle_docs_theme"
html_theme_path = [moodle_docs_theme.get_html_theme_path()]

html_theme_options = {
    "project_name": "moodle-tiptap_office",
    "tagline": "Importar do Word (.docx) no editor TipTap do Moodle",
    "github_url": "https://github.com/moodle-by-kelsoncm/moodle-tiptap_office",
    "github_repo": "moodle-by-kelsoncm/moodle-tiptap_office",
    "github_version": "main",
    "doc_path": "docs/pt-br/",
    "show_edit_on_github": True,
    "enable_dark_mode": True,
    "enable_language_selector": True,
    "navigation_links": "Início|index, Instalação|installation, Uso|usage",
}

html_static_path = []
