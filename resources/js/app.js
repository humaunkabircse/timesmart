import './bootstrap';
import '../css/app.css';

import { createApp, h, Fragment } from 'vue';
import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import FloatingContactButton from './Components/FloatingContactButton.vue';
import Toast from './Components/Toast.vue';
import { setupInertiaPageViews } from './analytics';

let siteBrand = '';
let defaultTitle = '';

createInertiaApp({
  title: (title) => {
    if (!title) {
      return defaultTitle || siteBrand;
    }
    if (siteBrand && title.includes(siteBrand)) {
      return title;
    }
    if (defaultTitle && title.includes(defaultTitle)) {
      return title;
    }
    return siteBrand ? `${title} - ${siteBrand}` : title;
  },
  resolve: (name) => resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
  setup({ el, App, props, plugin }) {
    const shared = props.initialPage?.props || {};
    siteBrand = shared.brandName || shared.siteName || shared.seo?.og_site_name || '';
    defaultTitle = shared.seoSiteTitle || siteBrand;

    setupInertiaPageViews();

    const app = createApp({
      render: () => h(Fragment, null, [
        h(App, props),
        h(FloatingContactButton, {
          // Contacts will be fetched dynamically from the API
          contacts: {}
        }),
        h(Toast)
      ])
    });

    return app
      .use(plugin)
      .mount(el);
  },
});
