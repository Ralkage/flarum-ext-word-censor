import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import SettingsPage from 'flarum/forum/components/SettingsPage';
import Switch from 'flarum/common/components/Switch';

app.initializers.add('ralkage/word-censor', () => {
  extend(SettingsPage.prototype, 'settingsItems', function (items) {
    const user = app.session.user;
    if (!user) return;

    items.add(
      'wordCensor',
      <div className="Form-group">
        <Switch
          state={user.attribute('wordCensorEnabled') !== false}
          onchange={(value) => {
            user.savePreferences({ wordCensorEnabled: value }).then(() => {
              // Reload to re-fetch posts with updated censoring
              window.location.reload();
            });
          }}
        >
          {app.translator.trans('ralkage-word-censor.forum.settings.word_censor_label')}
        </Switch>
        <p className="helpText">
          {app.translator.trans('ralkage-word-censor.forum.settings.word_censor_help')}
        </p>
      </div>,
      -10
    );
  });
});
