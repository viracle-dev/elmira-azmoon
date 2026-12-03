/* ==========================================================
   بلاک‌های سفارشی و قالب‌بندی‌های متن المیرا آزمون (ویرایشگر)
   بدون مرحلهٔ build: فقط از ماژول‌های سراسری wp.* استفاده می‌کند.
   ========================================================== */
(function (wp) {
  'use strict';

  var el = wp.element.createElement;
  var Fragment = wp.element.Fragment;
  var be = wp.blockEditor;
  var c = wp.components;
  var SSR = wp.serverSideRender;
  var rt = wp.richText;

  /* ---------- قالب‌بندی‌های متن: <b> و <small> ----------
     طرح برای خط اول و دوم کارت‌ها از <b> و <small> استفاده می‌کند. */
  function inlineFormat(name, tag, title, icon) {
    rt.registerFormatType(name, {
      title: title,
      tagName: tag,
      className: null,
      edit: function (props) {
        return el(be.RichTextToolbarButton, {
          icon: icon,
          title: title,
          isActive: props.isActive,
          onClick: function () { props.onChange(rt.toggleFormat(props.value, { type: name })); }
        });
      }
    });
  }
  inlineFormat('elmira/b', 'b', 'خط اصلی (b)', 'editor-bold');
  inlineFormat('elmira/small', 'small', 'متن کوچک (small)', 'editor-textcolor');

  /* ---------- برچسب فارسی تنظیمات ---------- */
  var LABELS = {
    tagName: 'تگ HTML', url: 'لینک (مثل /shop/ یا آدرس کامل)', booking: 'لینک به سامانهٔ نوبت‌دهی',
    newTab: 'باز شدن در تب جدید', label: 'برچسب دسترس‌پذیری', icon: 'نام آیکون (Phosphor)',
    variant: 'نوع', wrapClass: 'کلاس قاب آیکون', kind: 'نوع دکمه', text: 'متن کنار لوگو',
    link: 'لینک به صفحهٔ اصلی', logoClass: 'کلاس لوگو', imageUrl: 'آدرس عکس', imageId: 'شناسهٔ عکس',
    title: 'عنوان', emptyText: 'متن سبد خالی', placeholder: 'متن راهنما', okText: 'پیام موفقیت'
  };

  function controlsFor(name, props) {
    var type = wp.blocks.getBlockType(name);
    var attrs = (type && type.attributes) || {};
    var out = [];
    Object.keys(attrs).forEach(function (key) {
      var def = attrs[key];
      if (key === 'className' || key === 'anchor' || key === 'style' || key === 'lock' || key === 'metadata') return;
      if (key === 'imageId' || key === 'backgroundColor' || key === 'textColor' || key === 'gradient') return;
      var label = LABELS[key] || key;
      var val = props.attributes[key];
      var set = function (v) { var o = {}; o[key] = v; props.setAttributes(o); };
      if (def.type === 'boolean') {
        out.push(el(c.ToggleControl, { key: key, label: label, checked: !!val, onChange: set, __nextHasNoMarginBottom: true }));
      } else if (def.enum) {
        out.push(el(c.SelectControl, {
          key: key, label: label, value: val, onChange: set, __nextHasNoMarginBottom: true,
          options: def.enum.map(function (v) { return { label: v, value: v }; })
        }));
      } else if (def.type === 'string') {
        out.push(el(c.TextControl, { key: key, label: label, value: val || '', onChange: set, __nextHasNoMarginBottom: true }));
      } else if (def.type === 'number') {
        out.push(el(c.TextControl, { key: key, type: 'number', label: label, value: val || 0, onChange: function (v) { set(parseInt(v, 10) || 0); } }));
      }
    });
    return out;
  }

  function inspector(name, props, extra) {
    return el(be.InspectorControls, null,
      el(c.PanelBody, { title: 'تنظیمات', initialOpen: true }, controlsFor(name, props), extra || null));
  }

  /* ---------- جعبه / لینک‌جعبه (ظرف با بلاک‌های داخلی) ---------- */
  wp.blocks.registerBlockType('elmira/box', {
    edit: function (props) {
      var a = props.attributes;
      var isLink = a.booking || !!a.url;
      var tag = isLink ? 'div' : (a.tagName === 'p' ? 'div' : a.tagName || 'div');
      var blockProps = be.useBlockProps({ className: isLink ? 'is-elmira-link' : undefined });
      var inner = be.useInnerBlocksProps(blockProps, { templateLock: false, renderAppender: be.InnerBlocks.ButtonBlockAppender });
      return el(Fragment, null, inspector('elmira/box', props), el(tag, inner));
    },
    save: function () { return el(be.InnerBlocks.Content); }
  });

  /* ---------- بلاک‌های ساده با پیش‌نمایش سروری ---------- */
  ['elmira/icon', 'elmira/button', 'elmira/logo', 'elmira/cart-drawer', 'elmira/newsletter'].forEach(function (name) {
    wp.blocks.registerBlockType(name, {
      edit: function (props) {
        var blockProps = be.useBlockProps({ className: 'elmira-ssr' });
        return el(Fragment, null,
          inspector(name, props),
          el('div', blockProps, el(SSR, { block: name, attributes: props.attributes, httpMethod: 'POST' })));
      },
      save: function () { return null; }
    });
  });

  /* ---------- کپسول‌های عکس سالن: انتخاب عکس از کتابخانهٔ رسانه ---------- */
  wp.blocks.registerBlockType('elmira/salon-pills', {
    edit: function (props) {
      var picker = el(be.MediaUploadCheck, null, el(be.MediaUpload, {
        allowedTypes: ['image'],
        value: props.attributes.imageId,
        onSelect: function (m) { props.setAttributes({ imageId: m.id, imageUrl: m.url }); },
        render: function (o) { return el(c.Button, { variant: 'secondary', onClick: o.open }, 'انتخاب عکس'); }
      }));
      var blockProps = be.useBlockProps({ className: 'elmira-ssr' });
      return el(Fragment, null,
        inspector('elmira/salon-pills', props, picker),
        el('div', blockProps, el(SSR, { block: 'elmira/salon-pills', attributes: props.attributes, httpMethod: 'POST' })));
    },
    save: function () { return null; }
  });
})(window.wp);
