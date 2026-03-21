import app from 'flarum/admin/app';

app.initializers.add('ralkage/word-censor', () => {
  app.extensionData
    .for('ralkage-word-censor')
    .registerSetting({
      setting: 'ralkage-word-censor.word_list',
      label: app.translator.trans('ralkage-word-censor.admin.settings.word_list_label'),
      help: app.translator.trans('ralkage-word-censor.admin.settings.word_list_help'),
      type: 'textarea',
      placeholder: 'badword\nanother phrase\n...',
    })
    .registerSetting({
      setting: 'ralkage-word-censor.replacement',
      label: app.translator.trans('ralkage-word-censor.admin.settings.replacement_label'),
      help: app.translator.trans('ralkage-word-censor.admin.settings.replacement_help'),
      type: 'text',
      placeholder: '*',
    });
});
