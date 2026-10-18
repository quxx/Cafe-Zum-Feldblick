(function (blocks, element, editor, components, serverSideRender) {
  const el = element.createElement;
  const Preview = serverSideRender.default || serverSideRender;
  blocks.registerBlockType('feldblick/home-preview', {
    apiVersion: 3,
    title: 'Startseite: geschützte Vorschau',
    icon: 'visibility', category: 'theme',
    attributes: { kind: { type: 'string', enum: ['top', 'hours', 'posts', 'menu', 'contact-button', 'footer'] } },
    supports: { html: false, inserter: false, reusable: false },
    edit: function (props) {
      return el('div', editor.useBlockProps({ className: 'feldblick-home-preview' }),
        el(components.Disabled, {}, el(Preview, { block: 'feldblick/home-preview', attributes: props.attributes, httpMethod: 'POST' })));
    },
    save: () => null
  });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.serverSideRender);
