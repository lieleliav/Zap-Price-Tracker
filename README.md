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

## v1.2.8
* Added check for store id of zap.
this way it will always update by others store and not by your own shop that cause some problems!
option called in main file:
$siteid = false;
### options
"false" - meaning it will count your store as other stores.
number of shop id by zap - will ignore your store and adjust the price to lowest store excluding yours.

you can check your site id by going to
https://www.zap.co.il/clientcard.aspx?siteid=8953

the id number is 8953 in this case.

## v1.4.1
## חדש
- **תור עדכונים:** כל מוצר מתעדכן כמשימה נפרדת ב-Action Scheduler, כך שתקלה במוצר אחד לא עוצרת את האחרים.
- **ניסיונות חוזרים:** בתקלה זמנית מתבצעים עד 2 ניסיונות נוספים. אם זאפ חוסם את הבקשות, העדכון האוטומטי נעצר לשעה.
- **מצב העדכון:** המחיר בזאפ, שם החנות, מועד העדכון ושגיאות מוצגים ברשימת המוצרים ובעמוד המוצר.
- **כפתור "עדכן עכשיו"** לעדכון מיידי של מוצר.
- **עמוד הגדרות:** מזהה החנות בזאפ ותדירות העדכון, מ-10 דקות ועד פעם ביום.
- **הדבקת קישור:** אפשר להדביק קישור מלא לדף המוצר בזאפ במקום מזהה.

## תיקונים
- קריאת המחירים הותאמה למבנה הנוכחי של דפי המוצר בזאפ.
- המחיר המינימלי נשמר ולא נדרס על ידי מחיר נמוך יותר.
- מחירי אילת לא נכללים בחישוב.
- המחיר נשמר דרך WooCommerce, כך שגם המיון והסינון לפי מחיר מתעדכנים.
- כשאין הצעות או שהדף לא זמין, המחיר הקיים נשאר.
