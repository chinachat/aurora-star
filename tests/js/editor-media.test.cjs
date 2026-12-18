/**
 * Node-only behavioral test for assets/markdown/editor.js media-library insertion.
 *
 * It mocks just enough DOM / wp.media to exercise the real editor script:
 * saved selection, attachment insertion, media frame close, refocus, caret placement,
 * and cancel behavior. No browser or npm dependencies are required.
 */
const fs = require('fs');
const path = require('path');
const vm = require('vm');
const assert = require('assert');

const listeners = (el) => {
  el._listeners = el._listeners || {};
  el.addEventListener = el.addEventListener || function (name, fn) { (this._listeners[name] = this._listeners[name] || []).push(fn); };
  return el;
};

const document = {};
const textarea = listeners({
  id: 'mdp-source',
  value: '',
  selectionStart: 0,
  selectionEnd: 0,
  scrollTop: 0,
  disabled: false,
  focus() { document.activeElement = textarea; },
  setSelectionRange(start, end) { this.selectionStart = start; this.selectionEnd = end; }
});
const form = listeners({});
textarea.form = form;
const root = { querySelector() { return null; } };
const toolbar = listeners({});
const previewButton = listeners({});
const elements = {
  'mdp-editor': root,
  'mdp-source': textarea,
  'mdp-toolbar': toolbar,
  'mdp-toggle-preview': previewButton
};
document.getElementById = (id) => elements[id] || null;
document.activeElement = null;

let frame = null;
const mediaFactory = (options) => {
  frame = {
    options,
    handlers: {},
    attachment: null,
    on(name, fn) { this.handlers[name] = fn; },
    open() { this.opened = true; document.activeElement = 'wp-media-modal'; },
    state() {
      const attachment = this.attachment;
      return { get() { return { toJSON() { return attachment ? [attachment] : []; } }; } };
    },
    trigger(name) { if (this.handlers[name]) this.handlers[name](); }
  };
  return frame;
};

const sandbox = { console, setTimeout, clearTimeout, encodeURIComponent, Event: function () {} };
sandbox.window = sandbox;
sandbox.document = document;
sandbox.wp = { media: mediaFactory };
sandbox.mdpEditor = {
  restUrl: '/wp-json/mdp/v1',
  i18n: { mediaTitle: '从媒体库选择图片', mediaButton: '插入图片' }
};
vm.createContext(sandbox);
const editorPath = path.join(__dirname, '../../assets/markdown/editor.js');
vm.runInContext(fs.readFileSync(editorPath, 'utf8'), sandbox, { filename: editorPath });

const clickImageToolbar = () => {
  const button = { getAttribute: () => 'image' };
  toolbar._listeners.click[0]({
    target: { closest: () => button },
    preventDefault() {}
  });
};

// 1. Select an image: insert at the saved caret and refocus the textarea.
textarea.value = '前缀后缀';
textarea.focus();
textarea.setSelectionRange(2, 2);
clickImageToolbar();
assert.strictEqual(frame.options.title, '从媒体库选择图片');
assert.strictEqual(frame.options.button.text, '插入图片');
assert.strictEqual(frame.options.library.type, 'image');
assert.strictEqual(frame.options.multiple, false);
assert.strictEqual(document.activeElement, 'wp-media-modal', 'media modal should be the active UI while open');

frame.attachment = {
  url: 'http://127.0.0.1:18088/wp-content/uploads/2026/12/sample.png',
  alt: '测试 [图片] (示例)'
};
frame.trigger('select');
frame.trigger('close');
const firstSnippet = '![测试 \\[图片\\] (示例)](http://127.0.0.1:18088/wp-content/uploads/2026/12/sample.png)';
assert.strictEqual(textarea.value, '前缀' + firstSnippet + '后缀');
assert.strictEqual(document.activeElement, textarea, 'textarea must regain focus after selecting media');
assert.strictEqual(textarea.selectionStart, 2 + firstSnippet.length);
assert.strictEqual(textarea.selectionEnd, 2 + firstSnippet.length);
assert.strictEqual(textarea.scrollTop, 0);

// 2. Cancel media modal: original selection must be restored and focused.
textarea.value = 'ABCDE';
textarea.focus();
textarea.setSelectionRange(1, 3);
clickImageToolbar();
frame.trigger('close');
assert.strictEqual(textarea.value, 'ABCDE');
assert.strictEqual(document.activeElement, textarea, 'textarea must regain focus after cancelling media');
assert.strictEqual(textarea.selectionStart, 1);
assert.strictEqual(textarea.selectionEnd, 3);

// 3. Escape Markdown-sensitive alt text and URL characters, and reuse the cached frame.
textarea.value = 'X';
textarea.setSelectionRange(1, 1);
clickImageToolbar();
assert.strictEqual(frame.opened, true);
frame.attachment = { url: 'https://example.com/a b(1).png', alt: 'A*B' };
frame.trigger('select');
frame.trigger('close');
assert.strictEqual(textarea.value, 'X![A\\*B](https://example.com/a%20b\\(1\\).png)');
assert.strictEqual(document.activeElement, textarea);
assert.strictEqual(textarea.selectionStart, textarea.value.length);

console.log('JS editor media test: 18 assertions, 0 failures');
