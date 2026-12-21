<?php return array (
  'manifest-version' => '1.1',
  'manifest-attributes' => 
  array (
    'license' => 'MIT License

Copyright (c) 2026 Hitsteps

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
THE SOFTWARE.
',
    'readme' => '# Hitsteps Analytics for MODX Revolution

Connect your MODX Revolution 3.x site to [Hitsteps](https://www.hitsteps.com/?utm_source=modx&utm_medium=extras_listing&utm_campaign=modx_extras) with one opt-in public-page plugin: see who visits your site, where they come from and what they do. It adds no custom data store, Manager page, account permissions, billing, or backend tracking.

## Install

1. In MODX Manager, open **Extras → Installer** and use **Add New Package → Upload a Package** to select the `hitstepsanalytics-1.0.1-pl.transport.zip` file. Alternatively, place it in `core/packages/` and use **Add New Package → Search Locally for Packages**.
2. Select **Hitsteps Analytics** and click **Install**. The setup page has an unchecked tracking opt-in and a site-code field. Leave the checkbox unchecked to install disabled. To opt in during installation, tick it and enter a valid Hitsteps site code.
3. Finish the install. The plugin is installed as an active system plugin, but its tracking toggle remains off unless the installer opted in with a valid site code.

## Configure and consent

The install checkbox is the installer\'s express opt-in to enable the tracker on this MODX site. Visitor consent is a separate choice. Keep the site\'s existing privacy notice and consent manager in place; this Extra does not read or override a visitor\'s consent signal. If your consent manager controls scripts, keep its existing Hitsteps script under that manager\'s control rather than enabling a second unmanaged tag.

To configure after installation, open **Manage → Elements → Plugins**, select **Hitsteps Analytics**, and open **Properties**. Click **Default Properties Locked** to unlock the grid. Right-click `site_code` or `tracking_enabled`, choose **Edit Property**, enter the value, click **Done**, then click **Save** in the plugin editor. Set `tracking_enabled` to `true` to enable or `false` to disable. MODX may keep cached page output, so clear the MODX cache after changing either property (the Manager shortcut is **Ctrl+Shift+U**). A code is accepted only when the complete value is a 32-character hexadecimal code with an optional 1–5 alphanumeric suffix, or a `code=` URL containing that full value. Extra punctuation is rejected.

In your Hitsteps account, open the selected website\'s **Settings → GDPR Compliancy** to configure identity consent, form-identity capture, and IP anonymization. These settings are separate from this MODX install opt-in. Under the standard Hitsteps tracker, a visitor choosing No or making no choice can still be counted in page views, visits, configured actions, goals, and orders where separate commerce tracking is installed; the identity-cookie and identity-enrichment behavior follows the account\'s consent settings. Do not treat this setting as a general stop-tracking signal. Configure your site\'s notice and consent manager for the policy you need, and test the actual request behavior before enabling the Extra.

## What the plugin loads

When enabled, the plugin inserts one asynchronous script, `https://edgecdnplus.com/code?code=<site-code>`, immediately before the real closing `</head>` tag on eligible public HTML responses. A matching existing dashboard bootstrap or script is left in place, including a script deliberately held by a consent manager. Comments and unrelated `data-src` attributes do not count as active loaders. The plugin skips MODX Manager, non-GET/HEAD requests, responses whose MIME type is not `text/html`, routes in **Excluded path prefixes**, disabled tracking, invalid codes, and pages that already contain a matching Hitsteps loader. No Hitsteps request is made by installation or configuration.

The browser tracker sends page URL, page title, referrer, page-load timing, browser and display signals, language and time-zone signals, campaign attribution values, and any custom dimensions or actions configured by the site. Hitsteps uses these measurements to group visits and render traffic, source, device, activity, and conversion reports; the site code associates them with your Hitsteps website. Identity cookies and identity enrichment follow the selected Hitsteps privacy settings. Orders are measured only when the site\'s separate commerce tracking is installed. Review [Hitsteps privacy and data controls](https://www.hitsteps.com/guide/privacy-and-data-controls/) and your site\'s consent requirements before enabling the tag.

## Disable

Open **Manage → Elements → Plugins**, select **Hitsteps Analytics**, and open **Properties**. Click **Default Properties Locked**, right-click `tracking_enabled`, choose **Edit Property**, set its value to `false`, click **Done**, then click **Save** in the plugin editor. Clear the MODX cache (**Ctrl+Shift+U**) so cached pages are regenerated. The plugin remains installed and stops inserting the loader.

## Uninstall

Open **Extras → Installer**, select **Hitsteps Analytics**, choose **Uninstall**, and confirm. The package removes its plugin, category, and installed policy file under `core/components/hitstepsanalytics/`. It creates no tables, users, or permissions. Verify a public HTML page no longer contains the Hitsteps loader and that the site remains available.

## Data removal

For a request to remove data, use [Hitsteps Contact Support and ask for data deletion](https://www.hitsteps.com/contact.php); include only the information needed to identify the relevant site or records.

## Get started

Create your Hitsteps account from this tagged MODX signup path: <https://www.hitsteps.com/register.php?utm_source=modx&utm_medium=plugin&utm_campaign=modx_plugin>.

## Changelog

### 1.0.1-pl (2026-12-21)

- Public documentation release for the MODX Extras directory: the readme now documents the package for public use, adds this changelog, and gives the data-removal contact its own section.
- No change to tracker behaviour, plugin code, install options, or uninstall behaviour.

### 1.0.0-pl (2026-12-04)

- First release: one opt-in Hitsteps loader for public HTML pages on MODX Revolution 3.x, with install-time opt-in, site-code validation, path exclusions, disable and uninstall support.',
    'setup-options' => 'hitstepsanalytics-1.0.1-pl/setup-options.php',
  ),
  'manifest-vehicles' => 
  array (
    0 => 
    array (
      'vehicle_package' => '',
      'vehicle_class' => 'xPDO\\Transport\\xPDOObjectVehicle',
      'class' => 'MODX\\Revolution\\modNamespace',
      'guid' => 'f9c8db2952e3c366b9b295c0798d2559',
      'native_key' => 'hitstepsanalytics',
      'filename' => 'MODX/Revolution/modNamespace/7c73897868f33a093a129a5c0ce6b8cd.vehicle',
      'namespace' => 'hitstepsanalytics',
    ),
    1 => 
    array (
      'vehicle_package' => '',
      'vehicle_class' => 'xPDO\\Transport\\xPDOObjectVehicle',
      'class' => 'MODX\\Revolution\\modCategory',
      'guid' => '4b1a3bfada25fa9b2c935b044f3b25e1',
      'native_key' => NULL,
      'filename' => 'MODX/Revolution/modCategory/d3443688400dfbcb05019f737dd28900.vehicle',
      'namespace' => 'hitstepsanalytics',
    ),
  ),
);
