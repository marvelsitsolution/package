import {EditorState} from "@codemirror/state";
import {css} from "@codemirror/lang-css";
import {EditorView, lineNumbers} from "@codemirror/view";
import {linter, lintGutter} from "@codemirror/lint";
import {oneDark} from "@codemirror/theme-one-dark";
import {CSSLint} from "csslint";


function cssLintFunction(editor) {
    if (editor.state === undefined || editor.state.doc === undefined || editor.state.doc.toString() === "") {
        return [];
    }
    const results = CSSLint.verify(editor.state.doc.toString());
    const diagnostics = [];

    results.messages.forEach(message => {
        diagnostics.push({
            from: message.line - 1, // Convert to zero-based index
            to: message.line - 1, // Adjust this for character positioning
            severity: message.type, // 'warning' or 'error'
            message: message.message
        });
    });

    return diagnostics;
}


window.codeEditor = function (element, default_value, update_callback) {
    const updateListener = EditorView.updateListener.of((update) => {
        if (update.docChanged) {
            update_callback(update.state.doc.toString());
        }
    });
    const editor = new EditorView({
        state: EditorState.create({
            extensions: [css(), lineNumbers(), updateListener, oneDark,
                linter(cssLintFunction),
                lintGutter()],
            doc: default_value
        }),
        parent: element // Replace with your container element ID
    });
};

