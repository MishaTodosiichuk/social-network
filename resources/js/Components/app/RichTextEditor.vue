<script setup lang="ts">
import { onBeforeUnmount, ref, watch } from "vue";
import {
    BlockQuote,
    Bold,
    ClassicEditor,
    Essentials,
    Heading,
    Indent,
    IndentBlock,
    Italic,
    Link,
    List,
    Paragraph,
} from "ckeditor5";
import "ckeditor5/ckeditor5.css";

const modelValue = defineModel<string>({ default: "" });

const editorHost = ref<HTMLElement | null>(null);
let editorInstance: ClassicEditor | null = null;
let isSyncingFromModel = false;

async function initEditor(): Promise<void> {
    if (!editorHost.value || editorInstance) {
        return;
    }

    const editor = await ClassicEditor.create(editorHost.value, {
        licenseKey: "GPL",
        plugins: [
            Essentials,
            Paragraph,
            Bold,
            Italic,
            List,
            Heading,
            Indent,
            IndentBlock,
            Link,
            BlockQuote,
        ],
        toolbar: [
            "heading",
            "|",
            "bold",
            "italic",
            "|",
            "link",
            "|",
            "bulletedList",
            "numberedList",
            "|",
            "outdent",
            "indent",
            "|",
            "blockQuote",
        ],
        link: {
            addTargetToExternalLinks: true,
            decorators: {
                openInNewTab: {
                    mode: "manual",
                    label: "Open in a new tab",
                    attributes: {
                        target: "_blank",
                        rel: "noopener noreferrer",
                    },
                },
            },
        },
        initialData: modelValue.value || "",
    });

    editorInstance = editor;

    editor.model.document.on("change:data", () => {
        if (isSyncingFromModel) {
            return;
        }

        const html = editor.getData();
        if (html !== modelValue.value) {
            modelValue.value = html;
        }
    });
}

watch(
    editorHost,
    (el) => {
        if (el) {
            void initEditor();
        }
    },
    { immediate: true }
);

watch(modelValue, (nextValue) => {
    if (!editorInstance) {
        return;
    }

    const currentData = editorInstance.getData();
    const targetValue = nextValue ?? "";

    if (currentData !== targetValue) {
        isSyncingFromModel = true;
        editorInstance.setData(targetValue);
        isSyncingFromModel = false;
    }
});

onBeforeUnmount(async () => {
    if (editorInstance) {
        await editorInstance.destroy();
        editorInstance = null;
    }
});
</script>

<template>
    <div class="ck-editor-wrapper rounded-[4px] border border-[#dcdfe6] bg-white">
        <div ref="editorHost" />
    </div>
</template>

<style>
.ck-content > blockquote,
.ck-content > dl,
.ck-content > dd,
.ck-content > h1,
.ck-content > h2,
.ck-content > h3,
.ck-content > h4,
.ck-content > h5,
.ck-content > h6,
.ck-content > hr,
.ck-content > figure,
.ck-content > p,
.ck-content > pre {
    margin: revert;
}

.ck-content > ol,
.ck-content > ul {
    list-style: revert;
    margin: revert;
    padding: revert;
}

.ck-content > table {
    border-collapse: revert;
}

.ck-content > h1,
.ck-content > h2,
.ck-content > h3,
.ck-content > h4,
.ck-content > h5,
.ck-content > h6 {
    font-size: revert;
    font-weight: revert;
}

.ck-content a {
    text-decoration: underline;
    color: #4b9afa;
}

.ck-content-output > blockquote,
.ck-content-output > dl,
.ck-content-output > dd,
.ck-content-output > h1,
.ck-content-output > h2,
.ck-content-output > h3,
.ck-content-output > h4,
.ck-content-output > h5,
.ck-content-output > h6,
.ck-content-output > hr,
.ck-content-output > figure,
.ck-content-output > p,
.ck-content-output > pre {
    margin: revert;
}

.ck-content-output > *:last-child {
    margin-bottom: 0;
}

.ck-content-output > ol,
.ck-content-output > ul {
    list-style: revert;
    margin: revert;
    padding: revert;
}

.ck-content-output > table {
    border-collapse: revert;
}

.ck-content-output > h1,
.ck-content-output > h2,
.ck-content-output > h3,
.ck-content-output > h4,
.ck-content-output > h5,
.ck-content-output > h6 {
    font-size: revert;
    font-weight: revert;
}

.ck-content-output blockquote {
    border-left: 5px solid #ccc;
    font-style: italic;
    margin-left: 0;
    margin-right: 0;
    overflow: hidden;
    padding-left: 1.5em;
    padding-right: 1.5em;
}

.ck-content-output a {
    text-decoration: #4b9afa;
    color: blue;
}

.ck-content-output a.hashtag {
    background-color: #eaf4ff;
    color: #4156e2;
}
</style>
