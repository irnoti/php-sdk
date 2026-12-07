# all services: API reference

Generated from the irnoti API reference. Every call is a thin wrapper over one HTTP endpoint (`https://api.irnoti.com/v1` + path). *Scope* is the API-key scope the call needs; *sandbox* means an `irn_test_…` key works.

## sms

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->sms()->sos($params)` | `POST /sms/sos` | `sms.send` | — | ارسال تضمین‌شده (SOS) |
| `$irnoti->sms()->send($params)` | `POST /sms/send` | `sms.send` | yes | ارسال پیامک |
| `$irnoti->sms()->quote($params)` | `POST /sms/quote` | `sms.read` | yes | برآورد هزینه |
| `$irnoti->sms()->pattern($params)` | `POST /sms/pattern` | `sms.send` | yes | ارسال پترن (قالب) |
| `$irnoti->sms()->listMessages($params)` | `GET /sms/messages` | `sms.read` | yes | فهرست پیام‌ها |
| `$irnoti->sms()->getMessage($id)` | `GET /sms/messages/{id}` | `sms.read` | yes | جزئیات یک پیام |
| `$irnoti->sms()->listLines()` | `GET /sms/lines` | `sms.read` | — | خطوط من |
| `$irnoti->sms()->scheduled()` | `GET /sms/scheduled` | `sms.read` | — | ارسال‌های زمان‌بندی‌شده و تدریجی |
| `$irnoti->sms()->cancelBatch($id)` | `POST /sms/batches/{id}/cancel` | `sms.send` | — | لغو دستهٔ زمان‌بندی‌شده |
| `$irnoti->sms()->batchPause($id)` | `POST /sms/batches/{id}/pause` | `sms.send` | — | توقف ارسال تدریجی |
| `$irnoti->sms()->batchResume($id)` | `POST /sms/batches/{id}/resume` | `sms.send` | — | ادامهٔ ارسال تدریجی |
| `$irnoti->sms()->check($id)` | `POST /sms/messages/{id}/check` | `sms.read` | — | استعلام فوری وضعیت تحویل |

## phonebook

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->phonebook()->listGroups()` | `GET /phonebook/groups` | `phonebook.read` | — | گروه‌های دفترچه تلفن |
| `$irnoti->phonebook()->createGroup($params)` | `POST /phonebook/groups` | `phonebook.write` | — | ساخت گروه |
| `$irnoti->phonebook()->addContacts($id, $params)` | `POST /phonebook/groups/{id}/contacts` | `phonebook.write` | — | افزودن مخاطب |
| `$irnoti->phonebook()->getGroup($id)` | `GET /phonebook/groups/{id}` | `phonebook.read` | — | جزئیات گروه |
| `$irnoti->phonebook()->updateGroup($id, $params)` | `PATCH /phonebook/groups/{id}` | `phonebook.write` | — | ویرایش گروه |
| `$irnoti->phonebook()->deleteGroup($id)` | `DELETE /phonebook/groups/{id}` | `phonebook.write` | — | حذف گروه |
| `$irnoti->phonebook()->listGroupContacts($id, $params)` | `GET /phonebook/groups/{id}/contacts` | `phonebook.read` | — | مخاطبین یک گروه |
| `$irnoti->phonebook()->importContacts($id, $params)` | `POST /phonebook/groups/{id}/import` | `phonebook.write` | — | درون‌ریزی مخاطب از فایل |
| `$irnoti->phonebook()->addGroupMembers($id, $params)` | `POST /phonebook/groups/{id}/members` | `phonebook.write` | — | افزودن مخاطب موجود به گروه |
| `$irnoti->phonebook()->removeGroupMember($id, $contactId)` | `DELETE /phonebook/groups/{id}/contacts/{contactId}` | `phonebook.write` | — | خروج یک مخاطب از گروه |
| `$irnoti->phonebook()->removeGroupMembers($id, $params)` | `POST /phonebook/groups/{id}/members/remove` | `phonebook.write` | — | خروج چند مخاطب از گروه |
| `$irnoti->phonebook()->listContacts($params)` | `GET /phonebook/contacts` | `phonebook.read` | — | همهٔ مخاطبان |
| `$irnoti->phonebook()->createContact($params)` | `POST /phonebook/contacts` | `phonebook.write` | — | ساخت مخاطب |
| `$irnoti->phonebook()->deleteContacts($params)` | `POST /phonebook/contacts/delete` | `phonebook.write` | — | حذف گروهی مخاطبان |
| `$irnoti->phonebook()->updateContact($id, $params)` | `PATCH /phonebook/contacts/{id}` | `phonebook.write` | — | ویرایش مخاطب |
| `$irnoti->phonebook()->deleteContact($id)` | `DELETE /phonebook/contacts/{id}` | `phonebook.write` | — | حذف مخاطب |

## broker

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->broker()->list()` | `GET /broker/bots` | `broker.read` | — | فهرست سرویس‌ها |
| `$irnoti->broker()->get($id)` | `GET /broker/bots/{id}` | `broker.read` | — | مشاهدهٔ یک ربات |
| `$irnoti->broker()->create($params)` | `POST /broker/bots` | `broker.write` | — | ثبت سرویس |
| `$irnoti->broker()->rename($id, $params)` | `PATCH /broker/bots/{id}` | `broker.write` | — | ویرایش نام |
| `$irnoti->broker()->replaceToken($id, $params)` | `PUT /broker/bots/{id}/token` | `broker.write` | — | تعویض توکن |
| `$irnoti->broker()->rotate($id)` | `POST /broker/bots/{id}/rotate` | `broker.write` | — | لینک جدید |
| `$irnoti->broker()->delete($id)` | `DELETE /broker/bots/{id}` | `broker.write` | — | حذف ربات |
| `$irnoti->broker()->request($id, $params)` | `POST /broker/bots/{id}/request` | `broker.request` | — | ارسال درخواست به تلگرام |
| `$irnoti->broker()->getUpdates($id, $params)` | `POST /broker/bots/{id}/updates` | `broker.request` | — | دریافت درخواست‌ها (Polling) |
| `$irnoti->broker()->getWebhook($id)` | `GET /broker/bots/{id}/webhook` | `broker.read` | — | وضعیت وب‌هوک |
| `$irnoti->broker()->setWebhook($id, $params)` | `PUT /broker/bots/{id}/webhook` | `broker.write` | — | تنظیم آدرس بازگشتی (وب‌هوک) |
| `$irnoti->broker()->deleteWebhook($id)` | `DELETE /broker/bots/{id}/webhook` | `broker.write` | — | حذف وب‌هوک |
| `$irnoti->broker()->move($id, $params)` | `POST /broker/bots/{id}/move` | `broker.write` | — | انتقال ربات به پروژه |

## wallet

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->wallet()->get()` | `GET /wallet` | `wallet.read` | — | اعتبار |
| `$irnoti->wallet()->transactions($params)` | `GET /wallet/transactions` | `wallet.read` | — | تراکنش‌های کیف پول |

## email

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->email()->send($params)` | `POST /email/send` | `email.send` | — | ارسال ایمیل |
| `$irnoti->email()->getStatus($id)` | `GET /email/outbound/{id}` | `email.read` | — | وضعیت و رویدادهای یک ایمیل |
| `$irnoti->email()->listOutbound($params)` | `GET /email/outbound` | `email.read` | — | فهرست ایمیل‌های ارسالی |
| `$irnoti->email()->cancel($id)` | `POST /email/outbound/{id}/cancel` | `email.send` | — | لغو ایمیل زمان‌بندی‌شده |
| `$irnoti->email()->otp($params)` | `GET /email/otp` | `email.read` | — | آخرین کدهای تأیید در صندوق |
| `$irnoti->email()->otpWait($params)` | `GET /email/otp/wait` | `email.read` | — | انتظار برای کد تأیید جدید |
| `$irnoti->email()->listMessages($params)` | `GET /email/messages` | `email.read` | — | فهرست نامه‌های دریافتی |
| `$irnoti->email()->getMessage($id, $params)` | `GET /email/messages/{id}` | `email.read` | — | خواندن یک نامه |
| `$irnoti->email()->messageActions($params)` | `POST /email/messages/actions` | `email.manage` | — | عملیات روی نامه‌ها |
| `$irnoti->email()->listDomains()` | `GET /email/domains` | `email.read` | — | فهرست دامنه‌ها |
| `$irnoti->email()->addDomain($params)` | `POST /email/domains` | `email.manage` | — | افزودن دامنه |
| `$irnoti->email()->checkDomain($id)` | `POST /email/domains/{id}/check` | `email.manage` | — | بررسی رکوردهای DNS |
| `$irnoti->email()->createMailbox($params)` | `POST /email/mailboxes` | `email.manage` | — | ساخت صندوق سازمانی |
| `$irnoti->email()->putTemplate($params)` | `PUT /email/templates` | `email.manage` | — | ساخت یا بروزرسانی قالب |
| `$irnoti->email()->addSuppression($params)` | `POST /email/suppressions` | `email.manage` | — | افزودن به فهرست ممنوعه |
| `$irnoti->email()->me()` | `GET /email/me` | `email.read` | — | وضعیت اشتراک و مصرف ایمیل |
| `$irnoti->email()->info()` | `GET /email/info` | `email.read` | — | نشانی SMTP و رویدادهای وب‌هوک |
| `$irnoti->email()->report($params)` | `GET /email/report` | `email.read` | — | گزارش مصرف و کیفیت ارسال |
| `$irnoti->email()->outboundCsv($params)` | `GET /email/outbound.csv` | `email.read` | — | خروجی CSV ارسال‌ها |
| `$irnoti->email()->counts($params)` | `GET /email/counts` | `email.read` | — | تعداد خوانده‌نشده‌ها |
| `$irnoti->email()->thread($threadId)` | `GET /email/threads/{threadId}` | `email.read` | — | رشتهٔ گفتگو |
| `$irnoti->email()->check($params)` | `POST /email/check` | `email.send` | — | اسپم‌سنج پیش از ارسال |
| `$irnoti->email()->checkSender($id)` | `POST /email/messages/{id}/check-sender` | `email.read` | — | بررسی اصالت فرستنده |
| `$irnoti->email()->saveDraft($params)` | `POST /email/drafts` | `email.manage` | — | ذخیرهٔ پیش‌نویس |
| `$irnoti->email()->emptyFolder($params)` | `POST /email/messages/empty` | `email.manage` | — | خالی‌کردن سطل زباله یا هرزنامه |
| `$irnoti->email()->sync($params)` | `POST /email/sync` | `email.read` | — | همگام‌سازی فوری صندوق |
| `$irnoti->email()->listMailboxes()` | `GET /email/mailboxes` | `email.read` | — | فهرست صندوق‌ها |
| `$irnoti->email()->mailboxSettings($id)` | `GET /email/mailboxes/{id}/settings` | `email.read` | — | تنظیمات اتصال نرم‌افزار ایمیل |
| `$irnoti->email()->updateMailbox($id, $params)` | `PATCH /email/mailboxes/{id}` | `email.manage` | — | ویرایش صندوق |
| `$irnoti->email()->resetMailboxPassword($id, $params)` | `POST /email/mailboxes/{id}/password` | `email.manage` | — | رمز جدید صندوق |
| `$irnoti->email()->deleteMailbox($id)` | `DELETE /email/mailboxes/{id}` | `email.manage` | — | حذف صندوق |
| `$irnoti->email()->getDomain($id)` | `GET /email/domains/{id}` | `email.read` | — | جزئیات دامنه و رکوردهای DNS |
| `$irnoti->email()->setCatchAll($id, $params)` | `PUT /email/domains/{id}/catch-all` | `email.manage` | — | تنظیم Catch-all |
| `$irnoti->email()->deleteDomain($id)` | `DELETE /email/domains/{id}` | `email.manage` | — | حذف دامنه |
| `$irnoti->email()->listAliases($id)` | `GET /email/domains/{id}/aliases` | `email.read` | — | فهرست نام‌های مستعار |
| `$irnoti->email()->addAlias($id, $params)` | `POST /email/domains/{id}/aliases` | `email.manage` | — | افزودن نام مستعار |
| `$irnoti->email()->updateAlias($id, $params)` | `PATCH /email/aliases/{id}` | `email.manage` | — | ویرایش مقصدهای نام مستعار |
| `$irnoti->email()->deleteAlias($id)` | `DELETE /email/aliases/{id}` | `email.manage` | — | حذف نام مستعار |
| `$irnoti->email()->listContacts($params)` | `GET /email/contacts` | `email.read` | — | فهرست مخاطبین |
| `$irnoti->email()->addContact($params)` | `POST /email/contacts` | `email.manage` | — | افزودن مخاطب |
| `$irnoti->email()->updateContact($id, $params)` | `PATCH /email/contacts/{id}` | `email.manage` | — | ویرایش مخاطب |
| `$irnoti->email()->deleteContact($id)` | `DELETE /email/contacts/{id}` | `email.manage` | — | حذف مخاطب |
| `$irnoti->email()->contactsCsv()` | `GET /email/contacts.csv` | `email.read` | — | خروجی CSV مخاطبین |
| `$irnoti->email()->importContactsCsv($params)` | `POST /email/contacts/import/csv` | `email.manage` | — | ورود مخاطبین از CSV |
| `$irnoti->email()->importContactsVcard($params)` | `POST /email/contacts/import/vcard` | `email.manage` | — | ورود مخاطبین از vCard |
| `$irnoti->email()->listLabels()` | `GET /email/labels` | `email.read` | — | فهرست برچسب‌ها |
| `$irnoti->email()->addLabel($params)` | `POST /email/labels` | `email.manage` | — | ساخت برچسب |
| `$irnoti->email()->updateLabel($id, $params)` | `PATCH /email/labels/{id}` | `email.manage` | — | ویرایش برچسب |
| `$irnoti->email()->deleteLabel($id)` | `DELETE /email/labels/{id}` | `email.manage` | — | حذف برچسب |
| `$irnoti->email()->listRules()` | `GET /email/rules` | `email.read` | — | فهرست قوانین |
| `$irnoti->email()->addRule($params)` | `POST /email/rules` | `email.manage` | — | ساخت قانون |
| `$irnoti->email()->updateRule($id, $params)` | `PATCH /email/rules/{id}` | `email.manage` | — | ویرایش قانون |
| `$irnoti->email()->deleteRule($id)` | `DELETE /email/rules/{id}` | `email.manage` | — | حذف قانون |
| `$irnoti->email()->listTemplates()` | `GET /email/templates` | `email.read` | — | فهرست قالب‌ها |
| `$irnoti->email()->deleteTemplate($id)` | `DELETE /email/templates/{id}` | `email.manage` | — | حذف قالب |
| `$irnoti->email()->listSuppressions()` | `GET /email/suppressions` | `email.read` | — | فهرست ممنوعه |
| `$irnoti->email()->removeSuppression($params)` | `DELETE /email/suppressions` | `email.manage` | — | خارج‌کردن از فهرست ممنوعه |
| `$irnoti->email()->listOtpRelays()` | `GET /email/otp-relays` | `email.read` | — | فهرست بازارسال کد تأیید |
| `$irnoti->email()->addOtpRelay($params)` | `POST /email/otp-relays` | `email.manage` | — | ساخت بازارسال کد تأیید |
| `$irnoti->email()->verifyOtpRelay($id, $params)` | `POST /email/otp-relays/{id}/verify` | `email.manage` | — | تأیید مقصد بازارسال |
| `$irnoti->email()->resendOtpRelay($id)` | `POST /email/otp-relays/{id}/resend` | `email.manage` | — | ارسال دوباره کد تأیید مقصد |
| `$irnoti->email()->testOtpRelay($id)` | `POST /email/otp-relays/{id}/test` | `email.manage` | — | ارسال آزمایشی |
| `$irnoti->email()->toggleOtpRelay($id, $params)` | `PATCH /email/otp-relays/{id}` | `email.manage` | — | روشن یا خاموش کردن بازارسال |
| `$irnoti->email()->deleteOtpRelay($id)` | `DELETE /email/otp-relays/{id}` | `email.manage` | — | حذف بازارسال |
| `$irnoti->email()->senderIcon($domain)` | `GET /email/sender-icon/{domain}` | `email.read` | — | آیکن فرستنده |

## tts

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->tts()->getSay($params)` | `GET /tts/say` | `tts.say` | yes | تبدیل متن به گفتار (GET) |
| `$irnoti->tts()->sayPost($params)` | `POST /tts/say` | `tts.say` | yes | تبدیل متن به گفتار (POST) |
| `$irnoti->tts()->info()` | `GET /public/tts/info` | — | — | صداها، قالب‌ها و تعرفهٔ TTS |

## ai

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->ai()->models()` | `GET /ai/models` | `ai.read` | — | فهرست مدل‌های هوش مصنوعی |
| `$irnoti->ai()->balance()` | `GET /ai/balance` | `ai.read` | — | موجودی اعتبار هوش مصنوعی |
| `$irnoti->ai()->chat($params)` | `POST /ai/chat/completions` | `ai.chat` | — | گفتگو با مدل (Chat Completions) |
| `$irnoti->ai()->images($params)` | `POST /ai/images/generations` | `ai.image` | — | ساخت تصویر |
| `$irnoti->ai()->embeddings($params)` | `POST /ai/embeddings` | `ai.embed` | — | بردار معنایی (Embedding) |
| `$irnoti->ai()->moderations($params)` | `POST /ai/moderations` | `ai.moderate` | — | پایش محتوا (Moderation) |
| `$irnoti->ai()->transcriptions($params)` | `POST /ai/audio/transcriptions` | `ai.stt` | — | تبدیل گفتار به متن |
| `$irnoti->ai()->decisions($params)` | `POST /ai/decisions` | `ai.decide` | — | تصمیم‌گیری (پرسش نوع‌دار) |
| `$irnoti->ai()->rerank($params)` | `POST /ai/rerank` | `ai.rerank` | — | مرتب‌سازی بر اساس ربط (Rerank) |
| `$irnoti->ai()->audio($params)` | `POST /ai/audio/generations` | `ai.audio` | — | ساخت موسیقی و افکت صوتی |

## video

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->video()->models()` | `GET /video/models` | `video.read` | — | فهرست مدل‌های ویدئو |
| `$irnoti->video()->create($params)` | `POST /video/jobs` | `video.create` | — | ثبت درخواست ساخت ویدئو |
| `$irnoti->video()->list($params)` | `GET /video/jobs` | `video.read` | — | فهرست ویدئوها |
| `$irnoti->video()->get($id)` | `GET /video/jobs/{id}` | `video.read` | — | وضعیت یک ویدئو |
| `$irnoti->video()->cancel($id)` | `POST /video/jobs/{id}/cancel` | `video.create` | — | لغو ساخت ویدئو |
| `$irnoti->video()->file($id)` | `GET /video/jobs/{id}/file` | `video.read` | — | دریافت فایل ویدئو |

## verify

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->verify()->info()` | `GET /verify/info` | `verify.read` | — | قیمت هر تأیید |
| `$irnoti->verify()->create($params)` | `POST /verify/sessions` | `verify.send` | yes | شروع نشست تأیید |
| `$irnoti->verify()->list($params)` | `GET /verify/sessions` | `verify.read` | — | فهرست نشست‌های تأیید |
| `$irnoti->verify()->get($id)` | `GET /verify/sessions/{id}` | `verify.read` | — | وضعیت یک نشست |
| `$irnoti->verify()->cancel($id)` | `POST /verify/sessions/{id}/cancel` | `verify.send` | — | لغو نشست |
| `$irnoti->verify()->stats()` | `GET /verify/stats` | `verify.read` | — | آمار تأیید |
| `$irnoti->verify()->publicInfo($token)` | `GET /verify/{token}` | — | — | اطلاعات صفحهٔ تأیید |
| `$irnoti->verify()->publicConfirm($token, $params)` | `POST /verify/{token}/confirm` | — | — | تأیید نشست با کاربر |
| `$irnoti->verify()->publicResend($token)` | `POST /verify/{token}/resend` | — | — | ارسال دوبارهٔ کد |

## services

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->services()->availability()` | `GET /services/availability` | `sms.read` | — | سرویس‌های فعال |
| `$irnoti->services()->prices()` | `GET /services/prices` | `sms.read` | — | تعرفهٔ سرویس‌ها |
| `$irnoti->services()->intlRates()` | `GET /services/international/rates` | `sms.read` | — | نرخ پیامک بین‌المللی |
| `$irnoti->services()->voicefiles()` | `GET /services/voicefile/files` | `sms.read` | — | پیام‌های صوتی آماده |
| `$irnoti->services()->smartApps()` | `GET /services/smart/apps` | `sms.read` | — | اپ‌های اعلان برای ارسال هوشمند |
| `$irnoti->services()->route($product)` | `GET /services/{product}/route` | `sms.read` | — | خط ارسال سرویس |
| `$irnoti->services()->audience($product)` | `GET /services/{product}/audience` | `sms.read` | — | تعداد مخاطب موجود |
| `$irnoti->services()->quote($product, $params)` | `POST /services/{product}/quote` | `sms.read` | — | برآورد قیمت سفارش |
| `$irnoti->services()->create($product, $params)` | `POST /services/{product}` | `sms.send` | — | ثبت سفارش سرویس |
| `$irnoti->services()->list($product)` | `GET /services/{product}` | `sms.read` | — | سفارش‌های یک سرویس |
| `$irnoti->services()->get($product, $id)` | `GET /services/{product}/{id}` | `sms.read` | — | جزئیات سفارش |
| `$irnoti->services()->refresh($product, $id)` | `POST /services/{product}/{id}/refresh` | `sms.read` | — | به‌روزرسانی وضعیت سفارش |
| `$irnoti->services()->cancel($product, $id)` | `POST /services/{product}/{id}/cancel` | `sms.send` | — | لغو سفارش |

## voip

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voip()->price()` | `GET /voip/price` | `sms.read` | — | تعرفهٔ تماس |
| `$irnoti->voip()->call($params)` | `POST /voip/calls` | `sms.send` | — | برقراری تماس (Click-to-Call) |
| `$irnoti->voip()->calls($params)` | `GET /voip/calls` | `sms.read` | — | تاریخچهٔ تماس‌ها |
| `$irnoti->voip()->otp()` | `POST /voip/otp` | `sms.send` | — | کد تأیید صوتی |
| `$irnoti->voip()->live()` | `GET /voip/live` | `sms.read` | — | تماس‌های زنده |

## linkTracker

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->linkTracker()->send($params)` | `POST /link-tracker/send` | `sms.send` | — | ارسال با لینک کوتاه ردیابی‌شده |
| `$irnoti->linkTracker()->holdouts()` | `GET /link-tracker/holdouts` | `sms.read` | — | آزمون‌های در انتظار تصمیم |
| `$irnoti->linkTracker()->holdoutNow($id)` | `POST /link-tracker/holdouts/{id}/send-now` | `sms.send` | — | تعیین فوری برندهٔ آزمون |
| `$irnoti->linkTracker()->campaigns()` | `GET /link-tracker/campaigns` | `sms.read` | — | کمپین‌های لینک‌دار |
| `$irnoti->linkTracker()->campaign($batchId)` | `GET /link-tracker/campaigns/{batchId}` | `sms.read` | — | گزارش کمپین لینک‌دار |

## numberBanks

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->numberBanks()->list()` | `GET /number-banks` | `sms.read` | — | فهرست بانک‌های شماره |
| `$irnoti->numberBanks()->facets($id)` | `GET /number-banks/{id}/facets` | `sms.read` | — | فیلترهای بانک |
| `$irnoti->numberBanks()->quote($params)` | `POST /number-banks/quote` | `sms.read` | — | برآورد هزینهٔ ارسال از بانک |
| `$irnoti->numberBanks()->send($params)` | `POST /number-banks/send` | `sms.send` | — | ارسال به شماره‌های بانک |

## projectSms

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->projectSms()->send($params)` | `POST /project-sms/send` | `project.sms.send` | — | ارسال پیامک پروژه |
| `$irnoti->projectSms()->pattern($params)` | `POST /project-sms/pattern` | `project.sms.send` | — | ارسال پترن پروژه |
| `$irnoti->projectSms()->quote($params)` | `POST /project-sms/quote` | `project.sms.read` | — | برآورد هزینهٔ پیامک پروژه |
| `$irnoti->projectSms()->messages($params)` | `GET /project-sms/messages` | `project.sms.read` | — | پیام‌های پروژه |
| `$irnoti->projectSms()->usage($params)` | `GET /project-sms/usage` | `project.sms.read` | — | مصرف بستهٔ پروژه |

## bots

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->bots()->info()` | `GET /botbuilder/info` | `bot.read` | — | اطلاعات ربات‌ساز |
| `$irnoti->bots()->list($params)` | `GET /botbuilder/bots` | `bot.read` | — | فهرست ربات‌ها |
| `$irnoti->bots()->get($id)` | `GET /botbuilder/bots/{id}` | `bot.read` | — | جزئیات ربات |
| `$irnoti->bots()->customers($id, $params)` | `GET /botbuilder/bots/{id}/customers` | `bot.read` | — | مشتریان ربات |
| `$irnoti->bots()->subscribers($id, $params)` | `GET /botbuilder/bots/{id}/subscribers` | `bot.read` | — | مشترکین ربات |
| `$irnoti->bots()->messages($id, $params)` | `GET /botbuilder/bots/{id}/messages` | `bot.read` | — | پیام‌های ارسالی ربات |
| `$irnoti->bots()->stats($id)` | `GET /botbuilder/bots/{id}/stats` | `bot.read` | — | آمار ارسال ربات |
| `$irnoti->bots()->shopOrders($id, $params)` | `GET /botbuilder/bots/{id}/shop/orders` | `bot.read` | — | سفارش‌های فروشگاه ربات |
| `$irnoti->bots()->shopStats($id)` | `GET /botbuilder/bots/{id}/shop/stats` | `bot.read` | — | آمار فروشگاه ربات |
| `$irnoti->bots()->send($id, $params)` | `POST /botbuilder/bots/{id}/send` | `bot.send` | — | ارسال پیام از ربات |
| `$irnoti->bots()->otp($id, $params)` | `POST /botbuilder/bots/{id}/otp` | `bot.send` | — | ارسال کد تأیید از ربات |

## push

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->push()->listApps($params)` | `GET /sdk-apps` | `broker.read` | — | فهرست اپ‌های پوش |
| `$irnoti->push()->getApp($id)` | `GET /sdk-apps/{id}` | `broker.read` | — | جزئیات اپ پوش |
| `$irnoti->push()->createApp($params)` | `POST /sdk-apps` | `broker.write` | — | ساخت اپ پوش |
| `$irnoti->push()->updateApp($id, $params)` | `PATCH /sdk-apps/{id}` | `broker.write` | — | ویرایش اپ پوش |
| `$irnoti->push()->appCredential($id, $params)` | `PUT /sdk-apps/{id}/credential` | `broker.write` | — | جایگزینی اعتبارنامهٔ Firebase |
| `$irnoti->push()->rotateApp($id)` | `POST /sdk-apps/{id}/rotate-key` | `broker.write` | — | چرخش کلید عمومی |
| `$irnoti->push()->moveApp($id, $params)` | `POST /sdk-apps/{id}/move` | `broker.write` | — | انتقال اپ به پروژه |
| `$irnoti->push()->deleteApp($id)` | `DELETE /sdk-apps/{id}` | `broker.write` | — | حذف اپ پوش |
| `$irnoti->push()->listDevices($id, $params)` | `GET /sdk-apps/{id}/devices` | `broker.read` | — | دستگاه‌های اپ |
| `$irnoti->push()->device($id, $deviceId)` | `GET /sdk-apps/{id}/devices/{deviceId}` | `broker.read` | — | جزئیات دستگاه |
| `$irnoti->push()->deleteDevice($id, $deviceId)` | `DELETE /sdk-apps/{id}/devices/{deviceId}` | `broker.write` | — | حذف دستگاه |
| `$irnoti->push()->contactLookup($id, $params)` | `GET /sdk-apps/{id}/contacts` | `broker.write` | — | جست‌وجوی مخاطب برای اتصال |
| `$irnoti->push()->deviceLink($id, $deviceId, $params)` | `PUT /sdk-apps/{id}/devices/{deviceId}/contact` | `broker.write` | — | اتصال دستگاه به مخاطب |
| `$irnoti->push()->deviceUnlink($id, $deviceId)` | `DELETE /sdk-apps/{id}/devices/{deviceId}/contact` | `broker.write` | — | جدا کردن دستگاه از مخاطب |
| `$irnoti->push()->send($id, $params)` | `POST /sdk-apps/{id}/send` | `broker.write` | — | ارسال پوش |
| `$irnoti->push()->cancelMessage($id, $messageId)` | `POST /sdk-apps/{id}/messages/{messageId}/cancel` | `broker.write` | — | لغو پوش زمان‌بندی‌شده |
| `$irnoti->push()->listMessages($id, $params)` | `GET /sdk-apps/{id}/messages` | `broker.read` | — | پوش‌های ارسالی |
| `$irnoti->push()->messageStats($id, $messageId)` | `GET /sdk-apps/{id}/messages/{messageId}/stats` | `broker.read` | — | آمار یک پوش |
| `$irnoti->push()->messagesCsv($id)` | `GET /sdk-apps/{id}/messages/export.csv` | `broker.read` | — | خروجی CSV پوش‌ها |
| `$irnoti->push()->analytics($id, $params)` | `GET /sdk-apps/{id}/analytics` | `broker.read` | — | تحلیل اپ |
| `$irnoti->push()->insights($id, $params)` | `GET /sdk-apps/{id}/insights` | `broker.read` | — | بینش رفتار کاربران |
| `$irnoti->push()->transports($id)` | `GET /sdk-apps/{id}/transports` | `broker.read` | — | وضعیت کانال‌های ارسال |
| `$irnoti->push()->setApns($id, $params)` | `PUT /sdk-apps/{id}/apns` | `broker.write` | — | تنظیم APNs مستقیم |
| `$irnoti->push()->deleteApns($id)` | `DELETE /sdk-apps/{id}/apns` | `broker.write` | — | حذف APNs |
| `$irnoti->push()->setWebpush($id, $params)` | `POST /sdk-apps/{id}/webpush` | `broker.write` | — | فعال‌سازی وب‌پوش |
| `$irnoti->push()->deleteWebpush($id)` | `DELETE /sdk-apps/{id}/webpush` | `broker.write` | — | حذف وب‌پوش |
| `$irnoti->push()->listAutomations($id)` | `GET /sdk-apps/{id}/automations` | `broker.read` | — | اتوماسیون‌های پوش |
| `$irnoti->push()->createAutomation($id, $params)` | `POST /sdk-apps/{id}/automations` | `broker.write` | — | ساخت اتوماسیون پوش |
| `$irnoti->push()->updateAutomation($id, $aid, $params)` | `PATCH /sdk-apps/{id}/automations/{aid}` | `broker.write` | — | ویرایش اتوماسیون |
| `$irnoti->push()->deleteAutomation($id, $aid)` | `DELETE /sdk-apps/{id}/automations/{aid}` | `broker.write` | — | حذف اتوماسیون |
| `$irnoti->push()->automationRuns($id, $aid)` | `GET /sdk-apps/{id}/automations/{aid}/runs` | `broker.read` | — | اجراهای اتوماسیون |
| `$irnoti->push()->listForms($id)` | `GET /sdk-apps/{id}/forms` | `broker.read` | — | فرم‌های اپ |
| `$irnoti->push()->createForm($id, $params)` | `POST /sdk-apps/{id}/forms` | `broker.write` | — | ساخت فرم |
| `$irnoti->push()->updateForm($id, $fid, $params)` | `PATCH /sdk-apps/{id}/forms/{fid}` | `broker.write` | — | ویرایش فرم |
| `$irnoti->push()->deleteForm($id, $fid)` | `DELETE /sdk-apps/{id}/forms/{fid}` | `broker.write` | — | حذف فرم |
| `$irnoti->push()->formStats($id, $fid, $params)` | `GET /sdk-apps/{id}/forms/{fid}/stats` | `broker.read` | — | آمار فرم |
| `$irnoti->push()->listFeeds($id)` | `GET /sdk-apps/{id}/feeds` | `broker.read` | — | فیدهای خودکار |
| `$irnoti->push()->createFeed($id, $params)` | `POST /sdk-apps/{id}/feeds` | `broker.write` | — | ساخت فید |
| `$irnoti->push()->updateFeed($id, $fid, $params)` | `PATCH /sdk-apps/{id}/feeds/{fid}` | `broker.write` | — | ویرایش فید |
| `$irnoti->push()->deleteFeed($id, $fid)` | `DELETE /sdk-apps/{id}/feeds/{fid}` | `broker.write` | — | حذف فید |
| `$irnoti->push()->checkFeed($id, $fid)` | `POST /sdk-apps/{id}/feeds/{fid}/check` | `broker.write` | — | بررسی فوری فید |

## voipRouting

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipRouting()->listRoutes()` | `GET /voip/routes` | `sms.read` | — | مسیر تماس شماره‌ها |
| `$irnoti->voipRouting()->putRoute($numberId, $params)` | `PUT /voip/routes/{numberId}` | `sms.send` | — | تنظیم مسیر یک شماره |
| `$irnoti->voipRouting()->deleteRoute($numberId)` | `DELETE /voip/routes/{numberId}` | `sms.send` | — | حذف مسیر شماره |
| `$irnoti->voipRouting()->routePreview($numberId, $params)` | `GET /voip/routes/{numberId}/preview` | `sms.read` | — | پیش‌نمایش مسیر در یک زمان |
| `$irnoti->voipRouting()->listGroups()` | `GET /voip/groups` | `sms.read` | — | گروه‌های زنگ |
| `$irnoti->voipRouting()->createGroup($params)` | `POST /voip/groups` | `sms.send` | — | ساخت گروه زنگ |
| `$irnoti->voipRouting()->updateGroup($id, $params)` | `PUT /voip/groups/{id}` | `sms.send` | — | ویرایش گروه زنگ |
| `$irnoti->voipRouting()->deleteGroup($id)` | `DELETE /voip/groups/{id}` | `sms.send` | — | حذف گروه زنگ |
| `$irnoti->voipRouting()->listIvrs()` | `GET /voip/ivrs` | `sms.read` | — | منوهای صوتی (IVR) |
| `$irnoti->voipRouting()->createIvr($params)` | `POST /voip/ivrs` | `sms.send` | — | ساخت IVR |
| `$irnoti->voipRouting()->updateIvr($id, $params)` | `PUT /voip/ivrs/{id}` | `sms.send` | — | ویرایش IVR |
| `$irnoti->voipRouting()->deleteIvr($id)` | `DELETE /voip/ivrs/{id}` | `sms.send` | — | حذف IVR |
| `$irnoti->voipRouting()->listTimeConditions()` | `GET /voip/time-conditions` | `sms.read` | — | شرط‌های زمانی |
| `$irnoti->voipRouting()->createTimeCondition($params)` | `POST /voip/time-conditions` | `sms.send` | — | ساخت شرط زمانی |
| `$irnoti->voipRouting()->updateTimeCondition($id, $params)` | `PUT /voip/time-conditions/{id}` | `sms.send` | — | ویرایش شرط زمانی |
| `$irnoti->voipRouting()->deleteTimeCondition($id)` | `DELETE /voip/time-conditions/{id}` | `sms.send` | — | حذف شرط زمانی |
| `$irnoti->voipRouting()->listExtensions()` | `GET /voip/extensions` | `sms.read` | — | شماره‌های داخلی |
| `$irnoti->voipRouting()->createExtension($params)` | `POST /voip/extensions` | `sms.send` | — | ساخت داخلی |
| `$irnoti->voipRouting()->updateExtension($id, $params)` | `PUT /voip/extensions/{id}` | `sms.send` | — | ویرایش داخلی |
| `$irnoti->voipRouting()->deleteExtension($id)` | `DELETE /voip/extensions/{id}` | `sms.send` | — | حذف داخلی |

## voipSip

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipSip()->list()` | `GET /voip/sip-accounts` | `sms.read` | — | حساب‌های SIP |
| `$irnoti->voipSip()->create($params)` | `POST /voip/sip-accounts` | `sms.send` | — | ساخت حساب SIP |
| `$irnoti->voipSip()->update($id, $params)` | `PATCH /voip/sip-accounts/{id}` | `sms.send` | — | تغییر داخلیِ حساب |
| `$irnoti->voipSip()->config($id)` | `GET /voip/sip-accounts/{id}/config` | `sms.read` | — | تنظیمات اتصال سافت‌فون |
| `$irnoti->voipSip()->credentials($id)` | `POST /voip/sip-accounts/{id}/credentials` | `sms.send` | — | دریافت اطلاعات ورود |
| `$irnoti->voipSip()->sync($id)` | `POST /voip/sip-accounts/{id}/sync` | `sms.send` | — | همگام‌سازی با مرکز تلفن |
| `$irnoti->voipSip()->rotate($id)` | `POST /voip/sip-accounts/{id}/rotate` | `sms.send` | — | چرخش رمز |
| `$irnoti->voipSip()->delete($id)` | `DELETE /voip/sip-accounts/{id}` | `sms.send` | — | حذف حساب SIP |
| `$irnoti->voipSip()->settings($id, $params)` | `PUT /voip/sip-accounts/{id}/settings` | `sms.send` | — | تنظیم حساب SIP |

## voipLive

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipLive()->hangup($id)` | `POST /voip/calls/{id}/hangup` | `sms.send` | — | قطع تماس |
| `$irnoti->voipLive()->hold($id, $params)` | `POST /voip/calls/{id}/hold` | `sms.send` | — | نگه‌داشتن تماس |
| `$irnoti->voipLive()->transfer($id, $params)` | `POST /voip/calls/{id}/transfer` | `sms.send` | — | انتقال تماس |
| `$irnoti->voipLive()->spy($id, $params)` | `POST /voip/calls/{id}/spy` | `sms.send` | — | شنود سرپرست |
| `$irnoti->voipLive()->listConferences()` | `GET /voip/conferences` | `sms.read` | — | کنفرانس‌ها |
| `$irnoti->voipLive()->createConference($params)` | `POST /voip/conferences` | `sms.send` | — | ساخت کنفرانس |
| `$irnoti->voipLive()->addParticipant($id, $params)` | `POST /voip/conferences/{id}/participants` | `sms.send` | — | افزودن شرکت‌کننده |
| `$irnoti->voipLive()->endConference($id)` | `POST /voip/conferences/{id}/end` | `sms.send` | — | پایان کنفرانس |

## voipCampaign

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipCampaign()->list()` | `GET /voip/campaigns` | `sms.read` | — | کمپین‌های تماس |
| `$irnoti->voipCampaign()->create($params)` | `POST /voip/campaigns` | `sms.send` | — | ساخت کمپین تماس |
| `$irnoti->voipCampaign()->get($id)` | `GET /voip/campaigns/{id}` | `sms.read` | — | جزئیات کمپین |
| `$irnoti->voipCampaign()->targets($id, $params)` | `GET /voip/campaigns/{id}/targets` | `sms.read` | — | مخاطبان کمپین |
| `$irnoti->voipCampaign()->results($id)` | `GET /voip/campaigns/{id}/results` | `sms.read` | — | نتایج کمپین |
| `$irnoti->voipCampaign()->start($id)` | `POST /voip/campaigns/{id}/start` | `sms.send` | — | شروع کمپین |
| `$irnoti->voipCampaign()->pause($id)` | `POST /voip/campaigns/{id}/pause` | `sms.send` | — | توقف کمپین |
| `$irnoti->voipCampaign()->cancel($id)` | `POST /voip/campaigns/{id}/cancel` | `sms.send` | — | لغو کمپین |
| `$irnoti->voipCampaign()->createVoiceConfirm($params)` | `POST /voice-confirm` | `sms.send` | — | تأیید تلفنی |
| `$irnoti->voipCampaign()->listVoiceConfirm()` | `GET /voice-confirm` | `sms.read` | — | فهرست تأییدهای تلفنی |
| `$irnoti->voipCampaign()->getVoiceConfirm($id)` | `GET /voice-confirm/{id}` | `sms.read` | — | نتیجهٔ تأیید تلفنی |
| `$irnoti->voipCampaign()->otpVoices()` | `GET /voip/otp-voices` | `sms.read` | — | صداهای کد تأیید صوتی |

## voipRecords

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipRecords()->list($params)` | `GET /voip/recordings` | `sms.read` | — | ضبط‌ها و پیام‌های صوتی |
| `$irnoti->voipRecords()->get($id)` | `GET /voip/recordings/{id}` | `sms.read` | — | جزئیات ضبط |
| `$irnoti->voipRecords()->link($id)` | `POST /voip/recordings/{id}/link` | `sms.read` | — | لینک موقت شنیدن |
| `$irnoti->voipRecords()->transcribe($id)` | `POST /voip/recordings/{id}/transcribe` | `sms.send` | — | رونویسی ضبط |
| `$irnoti->voipRecords()->delete($id)` | `DELETE /voip/recordings/{id}` | `sms.send` | — | حذف ضبط |

## voipReports

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipReports()->summary($params)` | `GET /voip/reports/summary` | `sms.read` | — | خلاصهٔ تماس‌ها |
| `$irnoti->voipReports()->calls($params)` | `GET /voip/reports/calls` | `sms.read` | — | گزارش تماس‌ها |
| `$irnoti->voipReports()->csv($params)` | `GET /voip/reports/calls.csv` | `sms.read` | — | خروجی CSV تماس‌ها |
| `$irnoti->voipReports()->listBlock()` | `GET /voip/blocklist` | `sms.read` | — | فهرست مسدودی |
| `$irnoti->voipReports()->addBlock($params)` | `POST /voip/blocklist` | `sms.send` | — | مسدود کردن شماره |
| `$irnoti->voipReports()->removeBlock($id)` | `DELETE /voip/blocklist/{id}` | `sms.send` | — | رفع مسدودی |
| `$irnoti->voipReports()->pricingMine()` | `GET /voip/pricing` | `sms.read` | — | تعرفهٔ VoIP حساب من |

## voipFlow

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipFlow()->list()` | `GET /voip/flows` | `sms.read` | — | بوم‌های مسیر تماس |
| `$irnoti->voipFlow()->get($numberId)` | `GET /voip/flows/{numberId}` | `sms.read` | — | بوم یک شماره |
| `$irnoti->voipFlow()->save($numberId, $params)` | `PUT /voip/flows/{numberId}` | `sms.send` | — | ذخیرهٔ پیش‌نویس بوم |
| `$irnoti->voipFlow()->delete($numberId)` | `DELETE /voip/flows/{numberId}` | `sms.send` | — | حذف بوم |
| `$irnoti->voipFlow()->publish($numberId, $params)` | `POST /voip/flows/{numberId}/publish` | `sms.send` | — | انتشار بوم |
| `$irnoti->voipFlow()->unpublish($numberId)` | `POST /voip/flows/{numberId}/unpublish` | `sms.send` | — | لغو انتشار |
| `$irnoti->voipFlow()->import($numberId)` | `POST /voip/flows/{numberId}/import` | `sms.send` | — | درون‌ریزی مسیر موجود به بوم |
| `$irnoti->voipFlow()->simulate($numberId, $params)` | `POST /voip/flows/{numberId}/simulate` | `sms.read` | — | شبیه‌سازی تماس روی بوم |
| `$irnoti->voipFlow()->check($params)` | `POST /voip/flows/check` | `sms.read` | — | اعتبارسنجی نمودار |
| `$irnoti->voipFlow()->layout($params)` | `POST /voip/flows/layout` | `sms.read` | — | چیدمان خودکار نمودار |
| `$irnoti->voipFlow()->ai($params)` | `POST /voip/flows/ai/draft` | `sms.send` | — | پیش‌نویس هوشمند بوم |

## voipNotify

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipNotify()->listSecrets()` | `GET /voip/notify/secrets` | `sms.read` | — | رمزهای امضای وب‌هوک |
| `$irnoti->voipNotify()->createSecret($params)` | `POST /voip/notify/secrets` | `sms.send` | — | ساخت رمز امضا |
| `$irnoti->voipNotify()->deleteSecret($id)` | `DELETE /voip/notify/secrets/{id}` | `sms.send` | — | حذف رمز امضا |
| `$irnoti->voipNotify()->notifyJobs()` | `GET /voip/notify/jobs` | `sms.read` | — | اعلان‌های اخیر |
| `$irnoti->voipNotify()->listDialActions()` | `GET /voip/dial-actions` | `sms.read` | — | کدهای شماره‌گیری |
| `$irnoti->voipNotify()->createDialAction($params)` | `POST /voip/dial-actions` | `sms.send` | — | ساخت کد شماره‌گیری |
| `$irnoti->voipNotify()->updateDialAction($id, $params)` | `PUT /voip/dial-actions/{id}` | `sms.send` | — | ویرایش کد شماره‌گیری |
| `$irnoti->voipNotify()->deleteDialAction($id)` | `DELETE /voip/dial-actions/{id}` | `sms.send` | — | حذف کد شماره‌گیری |

## voipWorkspaces

| Call | HTTP | Scope | Sandbox | What it does |
|---|---|---|---|---|
| `$irnoti->voipWorkspaces()->list()` | `GET /voip/workspaces` | `sms.read` | — | فهرست پروژه‌های VoIP |
| `$irnoti->voipWorkspaces()->create($params)` | `POST /voip/workspaces` | `sms.send` | — | ساخت پروژهٔ VoIP |
| `$irnoti->voipWorkspaces()->get($id)` | `GET /voip/workspaces/{id}` | `sms.read` | — | جزئیات پروژهٔ VoIP |
| `$irnoti->voipWorkspaces()->rename($id, $params)` | `PATCH /voip/workspaces/{id}` | `sms.send` | — | تغییر نام پروژهٔ VoIP |
| `$irnoti->voipWorkspaces()->delete($id)` | `DELETE /voip/workspaces/{id}` | `sms.send` | — | حذف پروژهٔ VoIP |
| `$irnoti->voipWorkspaces()->rotateAgent($id)` | `POST /voip/workspaces/{id}/agent/rotate` | `sms.send` | — | چرخش توکن عامل سانترال |
| `$irnoti->voipWorkspaces()->getServer($id)` | `GET /voip/workspaces/{id}/server` | `sms.read` | — | خواندن تنظیم سرور |
| `$irnoti->voipWorkspaces()->putServer($id, $params)` | `PUT /voip/workspaces/{id}/server` | `sms.send` | — | ذخیرهٔ تنظیم سرور |
| `$irnoti->voipWorkspaces()->attachNumber($id, $params)` | `POST /voip/workspaces/{id}/numbers` | `sms.send` | — | اتصال شمارهٔ خریداری‌شده |
| `$irnoti->voipWorkspaces()->detachNumber($id, $numberId)` | `DELETE /voip/workspaces/{id}/numbers/{numberId}` | `sms.send` | — | جدا کردن شماره از پروژه |
| `$irnoti->voipWorkspaces()->registerOwnNumbers($id, $params)` | `POST /voip/workspaces/{id}/own-numbers` | `sms.send` | — | ثبت شماره‌های خودتان |
| `$irnoti->voipWorkspaces()->createTrunk($id, $params)` | `POST /voip/workspaces/{id}/trunks` | `sms.send` | — | ساخت ترانک سفارشی |
| `$irnoti->voipWorkspaces()->trunkPlatform($id, $params)` | `POST /voip/workspaces/{id}/trunks/platform` | `sms.send` | — | ساخت ترانک روی شمارهٔ ما |
| `$irnoti->voipWorkspaces()->updateTrunk($id, $trunkId, $params)` | `PUT /voip/workspaces/{id}/trunks/{trunkId}` | `sms.send` | — | ویرایش ترانک |
| `$irnoti->voipWorkspaces()->loginTrunk($id, $trunkId)` | `POST /voip/workspaces/{id}/trunks/{trunkId}/login` | `sms.send` | — | ورود ترانک |
| `$irnoti->voipWorkspaces()->syncTrunk($id, $trunkId)` | `POST /voip/workspaces/{id}/trunks/{trunkId}/sync` | `sms.send` | — | همگام‌سازی ترانک |
| `$irnoti->voipWorkspaces()->checkTrunk($id)` | `POST /voip/workspaces/{id}/trunks/check` | `sms.read` | — | بررسی وضعیت ترانک‌ها |
| `$irnoti->voipWorkspaces()->deleteTrunk($id, $trunkId)` | `DELETE /voip/workspaces/{id}/trunks/{trunkId}` | `sms.send` | — | حذف ترانک |
