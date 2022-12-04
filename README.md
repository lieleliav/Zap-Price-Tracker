# Zap Price Tracker
#### Created By: LielXD
<br>
This is a plugin for <strong>Wordpress</strong> and <strong>Woocommerce</strong>.

## What this plugin does?
This plugin gives Woocommerce websites the ability to change their products price
<br>
according to the site zap.co.il <strong>Automatically</strong>!

## How Can I Setup the plugin?
First of all you need to make sure you have the [Requirements](#requirements).
<br>
<br>
then you need to download the plugin from <strong>releases page not as source code</strong>,
<br>
after you download go to your admin panel at wordpress and enter the plugins section (just like adding any other plugin).
<br>
last thing is to upload the plugin as zip to the website.
<br>
<br>
And that's it you have everything ready to work.

## Requirements
* [Wordpress](https://wordpress.org/)
* [Woocommerce](https://wordpress.org/plugins/woocommerce/)
* [Advanced Custom Fields](https://wordpress.org/plugins/advanced-custom-fields/)

# Updates
## v1.1.0
Added cron job for the function.<br>
Every 10 minutes the plugin will update the products.

** will add in the future the ability to set the cronjob timer!! **

## v1.2.0
* Replaced Plugin missing notification with admin_notices built in notification of wordpress
* Limit loop execution causing request timeout for large amount of products!
