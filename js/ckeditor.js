function getClassicEditorConstructor() {
  if (window.CKEDITOR && window.CKEDITOR.ClassicEditor) {
    return window.CKEDITOR.ClassicEditor;
  }

  if (window.ClassicEditor) {
    return window.ClassicEditor;
  }

  return null;
}

function initCkEditors() {
  const ClassicEditor = getClassicEditorConstructor();
  const CK = window.CKEDITOR || {};

  if (!ClassicEditor) {
    console.error("CKEditor konnte nicht geladen werden.");
    return;
  }

  const configuredPlugins = [
    CK.Essentials,
    CK.Paragraph,
    CK.Bold,
    CK.Italic,
    CK.Link,
    CK.List,
    CK.CodeBlock,
  ].filter(Boolean);

  const editorConfig = {
    licenseKey: "GPL",
    language: "de",
  };

  if (configuredPlugins.length > 0) {
    editorConfig.plugins = configuredPlugins;
    editorConfig.toolbar = [
      "undo",
      "redo",
      "|",
      "bold",
      "italic",
      "link",
      "|",
      "bulletedList",
      "numberedList",
      "|",
      "codeBlock",
    ];

    if (CK.CodeBlock) {
      editorConfig.codeBlock = {
        languages: [
          { language: "plaintext", label: "Plain text" },
          { language: "javascript", label: "JavaScript" },
          { language: "php", label: "PHP" },
          { language: "css", label: "CSS" },
          { language: "html", label: "HTML" },
          { language: "sql", label: "SQL" },
        ],
      };
    }
  }

  const hosts = document.querySelectorAll('[data-ckeditor="true"]');

  hosts.forEach((host) => {
    if (host.dataset.ckeditorInitialized === "true") {
      return;
    }

    const sourceTextareaId = host.getAttribute("data-source-textarea");
    const sourceTextarea = sourceTextareaId
      ? document.getElementById(sourceTextareaId)
      : null;
    const targetTextarea =
      sourceTextarea || (host.tagName === "TEXTAREA" ? host : null);

    if (targetTextarea && targetTextarea.hasAttribute("required")) {
      targetTextarea.removeAttribute("required");
    }

    const editorHeight = host.getAttribute("data-editor-height") || "240px";
    host.style.minHeight = editorHeight;

    ClassicEditor.create(host, editorConfig)
      .then((editor) => {
        host.dataset.ckeditorInitialized = "true";

        const editorRoot = editor.ui.view.element;
        if (editorRoot) {
          editorRoot.style.setProperty("--editor-height", editorHeight);
        }

        const editableElement = editor.ui.getEditableElement();
        if (editableElement) {
          editableElement.style.setProperty(
            "min-height",
            "var(--editor-height, 240px)",
            "important",
          );
        }

        if (!targetTextarea) {
          return;
        }

        targetTextarea.value = editor.getData();

        editor.model.document.on("change:data", () => {
          targetTextarea.value = editor.getData();
        });

        const form = targetTextarea.closest("form");
        if (form && form.dataset.ckeditorSubmitBound !== "true") {
          form.addEventListener("submit", () => {
            targetTextarea.value = editor.getData();
          });
          form.dataset.ckeditorSubmitBound = "true";
        }
      })
      .catch((error) => {
        console.error(error);
        host.innerHTML =
          '<div class="alert alert-warning p-2 small">CKEditor konnte nicht initialisiert werden. Bitte Seite neu laden.</div>';
      });
  });
}

if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initCkEditors);
} else {
  initCkEditors();
}

window.addEventListener("load", initCkEditors);
