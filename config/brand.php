<?php
declare(strict_types=1);

/**
 * TEMPLATE SETTINGS
 * For the next project, change only this file and replace the logo image.
 *
 * 1. Logo: replace assets/img/logo.jpg  (or change LOGO_PATH)
 * 2. Brand name: SITE_NAME
 * 3. WhatsApp: OWNER_WHATSAPP
 * 4. Contact details: phones, location, founder, bio
 * 5. Product wording: PRODUCT_NOUN, OWNER_ROLE, gallery / review copy
 *
 * Database login details do not go in this file.
 * Local XAMPP uses the defaults in config.php.
 * InfinityFree uses config.local.php, copied from config.local.example.php.
 */

define('SITE_NAME', 'The Cake Parlour');
define('SITE_TAGLINE', 'Self taught home baker · Kandy, Akurana');
define('SITE_DESCRIPTION', 'Official website of The Cake Parlour, a home bakery in Kandy, Akurana. Order cakes, browse the gallery, and read customer reviews.');
define('FOUNDER_NAME', 'Shameeha Shiyam');
define('SITE_BIO', "Founder Shameeha Shiyam\nSelf taught home baker\nDelivery and pickup in Akurana");
define('ABOUT_INTRO', 'The Cake Parlour is a home bakery in Kandy, Akurana. Shameeha Shiyam bakes cakes for birthdays, family orders, delivery, and pickup.');
define('ABOUT_STORY', 'Customers can browse today’s bakes, view the gallery, read reviews, and place an order on WhatsApp. A free bakery account is only used to save a name and WhatsApp number for orders, gallery photos, and reviews.');

define('LOGO_PATH', 'assets/img/logo.jpg');

define('OWNER_WHATSAPP', '0773263067');
define('OWNER_PHONE_PRIMARY', '0773263067');
define('OWNER_PHONE_SECONDARY', '0762121206');
define('OWNER_LOCATION', 'Kandy, Akurana');
define('CONTACT_INTRO', 'Order, ask about a flavour, or plan pickup in Akurana.');
define('SERVICE_NOTE', 'Delivery and pickup available.');

define('PRODUCT_NOUN', 'cake');
define('PRODUCT_NOUN_PLURAL', 'cakes');
define('OWNER_ROLE', 'baker');
define('BUSINESS_TYPE', 'bakery');

define('GALLERY_TITLE', 'Gallery');
define('GALLERY_INTRO', 'Customer cake photos.');
define('GALLERY_SHARE_BUTTON', 'Share your cake');
define('GALLERY_FORM_TITLE', 'Share a cake photo');
define('GALLERY_SHARE_TITLE', 'Share your cake');
define('GALLERY_SHARE_LEAD', 'Log in to post a photo.');
define('GALLERY_CAPTION_PLACEHOLDER', 'Chocolate birthday cake');
define('GALLERY_PHOTO_ALT', 'Customer cake photo');
define('GALLERY_OWN_PHOTO_ALT', 'Your cake photo');
define('GALLERY_EMPTY', 'No gallery photos have been kept yet.');
define('GALLERY_HOME_EMPTY', 'The gallery will fill up as customers share photos of their cakes.');
define('GALLERY_LOGIN_FLASH', 'Log in or create an account to share a cake photo.');
define('GALLERY_UPLOAD_SUCCESS', 'Photo uploaded. It will appear in the gallery after the baker keeps it.');

define('REVIEW_COMMENT_ERROR', 'Please write a little more about your cake.');
define('REVIEW_PLACEHOLDER', 'How was the cake, the flavour, and the delivery?');
define('REVIEW_EMPTY', 'No reviews yet. Be the first to share how your cake tasted.');

define('CONTACT_CALL_HEADING', 'Call the baker');
define('CONTACT_SENT_FLASH', 'Thank you. Your message was sent to the baker.');
define('SETUP_LEAD', 'This creates the MySQL database and tables used by the bakery website.');
define('TASTE_UPDATE_LINE', 'A new bake just dropped. See the photos and order here:');
define('ACCOUNT_NOTICE', 'This is the official Cake Parlour bakery website. A customer account uses your name, WhatsApp number, and a Cake Parlour password for orders, photos, and reviews.');
