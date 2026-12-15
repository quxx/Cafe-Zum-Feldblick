(function (blocks, element, editor, components, serverSideRender) {
  const el = element.createElement;
  const Preview = serverSideRender.default || serverSideRender;
  blocks.registerBlockType('feldblick/about-preview', {
    apiVersion: 3,
    title: 'Geschützte Vorschau',
    icon: 'visibility',
    category: 'theme',
    attributes: { kind: { type: 'string', enum: ['header', 'donation', 'contact-form', 'footer'] } },
    supports: { html: false, inserter: false, reusable: false },
    edit: function (props) {
      return el('div', editor.useBlockProps({ className: 'feldblick-about-preview' }),
        el(components.Disabled, {}, el(Preview, { block: 'feldblick/about-preview', attributes: props.attributes, httpMethod: 'POST' })));
    },
    save: function () { return null; }
  });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.serverSideRender);
