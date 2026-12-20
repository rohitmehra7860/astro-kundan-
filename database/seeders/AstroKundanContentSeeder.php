<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class AstroKundanContentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@admin.com')->first() ?? User::first();

        if (!$admin) {
            return;
        }

        $confirmedEmail = 'astrokundansharma@gmail.com';

        if (in_array(Setting::get('site_name'), [null, '', 'Website backend', 'Laravel', 'Astro Kundan'], true)) {
            Setting::set('site_name', 'Astrologer Kundan Swami');
        }

        if (empty(Setting::get('footer_text'))) {
            Setting::set('footer_text', '© {year} {site_name}. All rights reserved.');
        }

        $contactLocationsValue = Setting::get('contact_locations', '[]');
        $contactLocations = is_string($contactLocationsValue)
            ? json_decode($contactLocationsValue, true)
            : $contactLocationsValue;
        $contactLocations = is_array($contactLocations) ? $contactLocations : [];

        if (empty($contactLocations)) {
            $legacyEmail = Setting::get('site_email', '');
            $legacyPhone = Setting::get('site_phone', '');
            $legacyAddress = Setting::get('site_address', '');
            if (!empty($legacyEmail) || !empty($legacyPhone) || !empty($legacyAddress)) {
                $contactLocations[] = [
                    'name' => 'Main Office',
                    'address' => $legacyAddress,
                    'phones' => !empty($legacyPhone) ? array_map('trim', explode(',', $legacyPhone)) : [],
                    'emails' => !empty($legacyEmail) ? array_map('trim', explode(',', $legacyEmail)) : [],
                ];
            }
        }

        Setting::set('site_email', $confirmedEmail);
        Setting::set('mail_receive_address', json_encode([$confirmedEmail]));

        $providedLocations = [
            [
                'name' => 'Jai Jagdambey Jyotish Darbar',
                'address' => 'House no 10728, near KDM School, Patel Nagar, Civil Lines, Ludhiana, Punjab 141001',
                'phones' => ['094176 40928'],
                'emails' => [$confirmedEmail],
                'map_url' => 'https://share.google/FH3u5253GHm8YwTP1',
                'map_iframe' => '',
            ],
            [
                'name' => 'Vashikaran & Love Marriage Astrology',
                'address' => 'H 50, Kartar Avenue, Santosh Dharamshala Wali Street, Haibowal Kalan, Ludhiana, Punjab 141001',
                'phones' => ['089687 50262'],
                'emails' => [$confirmedEmail],
                'map_url' => 'https://share.google/akho4NuLOYvMN5Uj1',
                'map_iframe' => '',
            ],
        ];

        $locationsChanged = false;
        foreach ($providedLocations as $providedLocation) {
            $existingLocationIndex = collect($contactLocations)->search(function ($location) use ($providedLocation) {
                return ($location['map_url'] ?? null) === $providedLocation['map_url']
                    || strtolower(trim((string) ($location['address'] ?? ''))) === strtolower($providedLocation['address']);
            });

            if ($existingLocationIndex === false) {
                $contactLocations[] = $providedLocation;
                $locationsChanged = true;
                continue;
            }

            $savedEmails = $contactLocations[$existingLocationIndex]['emails'] ?? [];
            $savedEmails = is_array($savedEmails) ? $savedEmails : [$savedEmails];
            $hasConfirmedEmail = collect($savedEmails)->contains(
                fn ($email) => strcasecmp(trim((string) $email), $confirmedEmail) === 0
            );

            if (!$hasConfirmedEmail) {
                $savedEmails[] = $confirmedEmail;
                $contactLocations[$existingLocationIndex]['emails'] = array_values($savedEmails);
                $locationsChanged = true;
            }
        }

        if ($locationsChanged) {
            Setting::set('contact_locations', json_encode(array_values($contactLocations)));
        }

        $socialLinksValue = Setting::get('social_links', '[]');
        $socialLinks = is_string($socialLinksValue)
            ? json_decode($socialLinksValue, true)
            : $socialLinksValue;
        $socialLinks = is_array($socialLinks) ? array_values(array_filter($socialLinks, 'is_array')) : [];
        $providedSocialProfiles = [
            'facebook' => 'https://www.facebook.com/profile.php?id=61594251462950',
            'instagram' => 'https://www.instagram.com/astrokundansharma/',
            'youtube' => 'https://www.youtube.com/@astrokundansharma',
        ];

        $socialLinksChanged = false;
        foreach ($providedSocialProfiles as $platform => $url) {
            $profileIndex = collect($socialLinks)->search(
                fn ($profile) => strtolower(trim((string) ($profile['platform'] ?? ''))) === $platform
            );

            if ($profileIndex === false) {
                $socialLinks[] = ['platform' => $platform, 'custom_platform' => null, 'url' => $url, 'icon_id' => null];
                $socialLinksChanged = true;
            } elseif (($socialLinks[$profileIndex]['url'] ?? null) !== $url) {
                $socialLinks[$profileIndex]['url'] = $url;
                $socialLinksChanged = true;
            }
        }

        if ($socialLinksChanged) {
            Setting::set('social_links', json_encode($socialLinks));
        }

        $serviceCategory = Category::firstOrCreate(
            ['slug' => 'astrology-guidance'],
            [
                'name' => 'Astrology Guidance',
                'description' => 'Personal astrology and spiritual guidance consultations.',
                'type' => 'service',
            ]
        );

        $services = [
            [
                'title' => 'Love Problem Astrology Guidance',
                'slug' => 'love-relationship-guidance',
                'description' => 'Discuss relationship uncertainty, communication, and love marriage questions in a personal astrology consultation in Ludhiana.',
                'content' => '<h2>Relationship questions in Ludhiana</h2><p>Relationship problems can be hard. Talk about communication, compatibility, a breakup, or a love marriage problem in a private session. Astrologer Kundan Swami shares a traditional astrology view. Bring one question or a few. Share only what feels right.</p><h2>Topics you can discuss</h2><p>You can talk about a hard conversation, family views, or what you want from a relationship. You may be unsure what to do next. We can discuss your options. We cannot choose for you or change another person’s mind.</p><p>Astrology can offer a point of view. It cannot promise you will get back together or guarantee a result. Your choices and the other person’s consent matter. If you feel unsafe or very upset, speak with someone you trust or a trained professional.</p><p>You may also explore <a href="/services/marriage-compatibility">marriage compatibility</a> or read <a href="/blog/ex-love-back-astrology-guide">our guide to questions about an ex</a>. <a href="/contact">Contact Astrologer Kundan Swami</a> when you are ready.</p>',
                'legacy_title' => 'Love & Relationship Guidance',
                'legacy_description' => 'A private astrology consultation for questions about love, communication, and relationship choices.',
                'legacy_content_prefix' => 'Bring the relationship questions that matter to you to a personal astrology consultation.',
                'legacy_descriptions' => [
                    'Looking for love problem astrology in Ludhiana? Discuss relationship uncertainty, communication, and love marriage questions in a personal consultation.',
                    'Discuss relationship uncertainty, communication, and love marriage questions in a personal astrology consultation in Ludhiana.',
                ],
                'legacy_content_prefixes' => [
                    'Love problem astrology in LudhianaRelationship questions can feel difficult.',
                    'Love problem astrology in LudhianaBring questions about communication, compatibility, separation, or a love marriage problem to a personal astrology consultation.',
                    'Relationship questions in LudhianaRelationship questions can feel difficult.',
                ],
                'meta_title' => 'Love Problem Astrology in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Explore love problem astrology in Ludhiana with a private consultation about communication, relationship uncertainty, and love marriage questions.',
                'focus_keyword' => 'love problem astrology',
                'is_featured' => true,
                'faqs' => [
                    ['question' => 'What can I discuss in a relationship consultation?', 'answer' => 'You can share questions about communication, compatibility, or relationship direction. Share only the details you are comfortable providing.'],
                    ['question' => 'Can astrology guarantee that a relationship will work out?', 'answer' => 'No. A consultation offers perspective and guidance, but it cannot guarantee another person’s choices or a specific outcome.'],
                ],
            ],
            [
                'title' => 'Love Marriage Problem Guidance',
                'slug' => 'marriage-compatibility',
                'description' => 'Discuss love and marriage concerns, compatibility, family questions, and expectations in a personal astrology consultation in Ludhiana.',
                'content' => '<h2>Marriage questions and compatibility</h2><p>Marriage questions can involve family, values, or different plans. Bring the questions you want to discuss. Astrologer Kundan Swami can share a traditional astrology view. Together, you can think about next steps.</p><h2>Making a thoughtful choice</h2><p>You can ask what a reading may explain. A reading cannot make the choice for you. It cannot promise a certain marriage outcome.</p><p>Read about <a href="/services/kundli-matching">kundli matching</a> or <a href="/services/love-relationship-guidance">love problem guidance</a>. <a href="/contact">Contact Astrologer Kundan Swami</a> when you are ready.</p>',
                'legacy_title' => 'Marriage & Compatibility',
                'legacy_description' => 'Discuss compatibility, marriage questions, and relationship expectations in a personal consultation.',
                'legacy_content_prefix' => 'A marriage and compatibility consultation gives you space to discuss questions about a relationship, expectations, and traditional astrology perspectives on compatibility.',
                'legacy_descriptions' => [
                    'Looking for guidance with love marriage problems in Ludhiana? Discuss compatibility, family concerns, and relationship expectations in a personal astrology consultation.',
                    'Discuss a love marriage problem in Ludhiana, including compatibility, family concerns, and relationship expectations in a personal astrology consultation.',
                    'Discuss love and marriage concerns, compatibility, family questions, and expectations in a personal astrology consultation in Ludhiana.',
                ],
                'legacy_content_prefixes' => [
                    'Love marriage problem guidanceMarriage questions can involve compatibility, family concerns, or different expectations.',
                    'Love marriage problem guidanceA marriage and compatibility consultation gives you space to discuss questions about a relationship, expectations, and traditional astrology perspectives on compatibility.',
                    'Love marriage problem guidanceA marriage and compatibility consultation gives you space to discuss love marriage problems, family concerns, expectations, and traditional astrology perspectives on compatibility.',
                    'Marriage questions and compatibilityMarriage questions can involve compatibility, family concerns, or different expectations.',
                ],
                'meta_title' => 'Love Marriage Problem Astrology in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Discuss a love marriage problem, compatibility, and family concerns in a personal astrology consultation in Ludhiana. No outcome is guaranteed.',
                'focus_keyword' => 'love marriage problem',
                'is_featured' => true,
                'faqs' => [
                    ['question' => 'What is covered in a marriage compatibility consultation?', 'answer' => 'The discussion can cover your questions about compatibility and marriage expectations through a traditional astrology perspective.'],
                    ['question' => 'Do I need to share birth details when I enquire?', 'answer' => 'No. The website enquiry form does not ask for birth details. If they are useful for a consultation, you can decide what to share later.'],
                ],
            ],
            [
                'title' => 'Kundli Matching in Ludhiana',
                'slug' => 'kundli-matching',
                'description' => 'Explore traditional birth-chart matching in Ludhiana through astrology guidance on compatibility, marriage questions, and expectations.',
                'legacy_title' => 'Kundli Matching',
                'content' => '<h2>How kundli matching works</h2><p>Kundli matching is a traditional way to discuss birth-chart compatibility. Bring questions about the process or its interpretation. Astrologer Kundan Swami can explain the ideas in clear terms.</p><p>A kundli reading is for reflection. It cannot guarantee a marriage outcome or make decisions for the people involved.</p><p>You can also read about <a href="/services/marriage-compatibility">marriage compatibility</a> or <a href="/contact">send a question</a>.</p>',
                'legacy_description' => 'Explore traditional birth-chart compatibility questions in a personal kundli matching consultation.',
                'legacy_content_prefix' => 'Kundli matching is a traditional astrology practice used to discuss compatibility.',
                'legacy_descriptions' => ['Explore kundli matching in Ludhiana through a traditional astrology consultation about birth-chart compatibility, marriage questions, and expectations.'],
                'legacy_content_prefixes' => [
                    'Kundli matching in LudhianaKundli matching is a traditional astrology practice used to discuss compatibility.',
                    'Kundli matching in LudhianaKundli matching is a traditional way to discuss birth-chart compatibility.',
                    'How kundli matching worksKundli matching is a traditional way to discuss birth-chart compatibility.',
                ],
                'meta_title' => 'Kundli Matching in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Explore kundli matching in Ludhiana through a traditional astrology consultation about birth-chart compatibility and marriage expectations.',
                'focus_keyword' => 'kundli matching in Ludhiana',
                'is_featured' => true,
                'faqs' => [
                    ['question' => 'What information is used for kundli matching?', 'answer' => 'Traditional kundli matching may use birth date, time, and place. You do not need to enter those details on the website enquiry form.'],
                    ['question' => 'Does kundli matching predict a certain future?', 'answer' => 'No. It is a traditional interpretive practice and should not be treated as a certain prediction or a replacement for personal judgment.'],
                ],
            ],
            [
                'title' => 'Personal Horoscope Consultation',
                'slug' => 'personal-horoscope-consultation',
                'description' => 'Discuss horoscope questions in a personal astrology consultation with Astrologer Kundan Swami in Ludhiana, shaped around the topics you choose to bring.',
                'content' => '<h2>Personal astrology consultation in Ludhiana</h2><p>Use a personal horoscope consultation to discuss the astrology questions on your mind. The session is shaped around the topics you choose to bring.</p><p>Astrology is an interpretive tradition. Guidance is not a guarantee of future events.</p><p>Explore <a href="/services/kundli-matching">kundli matching</a> or <a href="/contact">send a private enquiry</a>.</p>',
                'legacy_description' => 'A one-to-one conversation about your horoscope questions and personal areas of focus.',
                'legacy_content_prefix' => 'Use a personal horoscope consultation to discuss the astrology questions on your mind.',
                'meta_title' => 'Personal Astrology Consultation | Astrologer Kundan Swami',
                'meta_description' => 'Discuss horoscope questions in a personal astrology consultation with Astrologer Kundan Swami in Ludhiana. Guidance is interpretive and never guaranteed.',
                'focus_keyword' => 'astrology consultation',
                'is_featured' => false,
                'faqs' => [
                    ['question' => 'Can I ask about more than one topic?', 'answer' => 'You can mention the topics you would like to discuss when you enquire so the consultation can be planned around your questions.'],
                    ['question' => 'Are horoscope readings guaranteed predictions?', 'answer' => 'No. A horoscope consultation provides an interpretive perspective and cannot guarantee future events.'],
                ],
            ],
            [
                'title' => 'Vashikaran Guidance in Ludhiana',
                'slug' => 'vashikaran-guidance',
                'description' => 'Discuss relationship concerns in a traditional astrology consultation in Ludhiana, with a focus on your own choices, consent, and questions.',
                'content' => '<h2>Vashikaran guidance in Ludhiana</h2><p>Use this session to talk about a personal or relationship concern. Ask about clear communication, boundaries, and choices you control. Astrologer Kundan Swami shares a traditional astrology view.</p><h2>A respectful way to talk</h2><p>You can ask questions and decide what feels useful. No one can promise control over another person or a certain result. Guidance should respect consent and personal choice.</p><p>For related topics, explore <a href="/services/love-relationship-guidance">love problem guidance</a> or <a href="/services/marriage-compatibility">marriage questions</a>. <a href="/contact">Contact Astrologer Kundan Swami</a> when ready.</p>',
                'legacy_title' => 'Vashikaran & Relationship Guidance',
                'legacy_description' => 'Discuss relationship concerns through a traditional astrology perspective, with guidance focused on respectful and consensual choices.',
                'legacy_content_prefix' => 'This consultation is for discussing personal and relationship concerns through a traditional astrology perspective.',
                'legacy_descriptions' => [
                    'Ask about vashikaran concerns in Ludhiana through a traditional astrology consultation focused on your own choices, consent, and relationship questions.',
                    'Discuss relationship concerns in a traditional astrology consultation in Ludhiana, with a focus on your own choices, consent, and questions.',
                ],
                'legacy_content_prefixes' => [
                    'Vashikaran guidance in LudhianaThis consultation is for discussing personal and relationship concerns through a traditional astrology perspective.',
                    'Vashikaran guidance in LudhianaUse this consultation to discuss personal or relationship concerns.',
                    'Vashikaran guidance in LudhianaUse this consultation to discuss personal or relationship concerns. Talk about communication, boundaries, and choices you control.',
                ],
                'meta_title' => 'Vashikaran Guidance in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Vashikaran guidance in Ludhiana through traditional astrology, with a focus on personal choices, consent, and relationship questions.',
                'focus_keyword' => 'vashikaran guidance in Ludhiana',
                'is_featured' => false,
                'faqs' => [
                    ['question' => 'Does this service guarantee influence over another person?', 'answer' => 'No. We do not promise control over another person or outcomes that override their choices.'],
                    ['question' => 'What is the focus of this consultation?', 'answer' => 'The focus is your concerns and respectful choices within your own relationships and circumstances.'],
                ],
            ],
            [
                'title' => 'Negative Energy & Black Magic Concerns',
                'slug' => 'negative-energy-guidance',
                'description' => 'Talk through black magic or negative energy concerns in a calm astrology consultation in Ludhiana. No diagnosis or guaranteed result is promised.',
                'content' => '<h2>Spiritual concerns and negative energy</h2><p>If you feel worried, you can describe what is on your mind in a calm, private consultation. We can discuss your concerns and practical next steps.</p><p>A consultation cannot prove a supernatural cause or guarantee a result. If you feel unsafe or distressed, speak with someone you trust or a qualified professional.</p><p>You can also explore <a href="/services/personal-horoscope-consultation">personal astrology guidance</a> or <a href="/contact">send a private enquiry</a>.</p>',
                'legacy_description' => 'A calm, non-judgmental consultation for people with spiritual or negative-energy concerns.',
                'legacy_content_prefix' => 'If you have spiritual or negative-energy concerns, you can discuss them in a calm, private consultation.',
                'legacy_descriptions' => ['Talk through black magic or negative energy concerns in a calm astrology consultation in Ludhiana. No diagnosis or guaranteed result is promised.'],
                'legacy_content_prefixes' => ['Black magic concernsIf you have spiritual or black magic concerns, you can discuss them in a calm, private astrology consultation in Ludhiana.'],
                'meta_title' => 'Black Magic Concerns & Astrology | Astrologer Kundan Swami',
                'meta_description' => 'Discuss black magic concerns and negative energy in a calm astrology consultation in Ludhiana. No diagnosis or guaranteed result is promised.',
                'focus_keyword' => 'black magic concerns',
                'is_featured' => true,
                'faqs' => [
                    ['question' => 'Can a consultation prove that black magic has affected me?', 'answer' => 'No. A consultation cannot establish that as a fact or guarantee a supernatural diagnosis. It can provide space to discuss your concerns and consider next steps.'],
                    ['question' => 'Will I be pressured to buy a ritual or remedy?', 'answer' => 'No. The website does not promise guaranteed outcomes or require you to purchase a ritual or remedy.'],
                ],
            ],
        ];

        foreach ($services as $data) {
            $faqs = $data['faqs'];
            $legacyDescriptions = array_values(array_filter(array_merge(
                [$data['legacy_description'] ?? null],
                $data['legacy_descriptions'] ?? []
            ), fn ($value) => $value !== null));
            $legacyContentPrefixes = array_values(array_filter(array_merge(
                [$data['legacy_content_prefix'] ?? null],
                $data['legacy_content_prefixes'] ?? []
            ), fn ($value) => $value !== null));
            $legacyTitle = $data['legacy_title'] ?? null;
            $metaTitle = $data['meta_title'] ?? null;
            $metaDescription = $data['meta_description'] ?? null;
            $focusKeyword = $data['focus_keyword'] ?? null;
            unset($data['faqs']);
            unset($data['legacy_description'], $data['legacy_descriptions'], $data['legacy_content_prefix'], $data['legacy_content_prefixes'], $data['legacy_title'], $data['meta_title'], $data['meta_description'], $data['focus_keyword']);

            $service = Service::firstOrCreate(
                ['slug' => $data['slug']],
                $data + [
                    'category_id' => $serviceCategory->id,
                    'author_id' => $admin->id,
                    'status' => 'published',
                    'is_pinned' => false,
                ]
            );

            $serviceUpdates = [];
            if ($legacyTitle !== null && $service->title === $legacyTitle) {
                $serviceUpdates['title'] = $data['title'];
            }
            if (
                in_array($service->description, $legacyDescriptions, true)
                && collect($legacyContentPrefixes)->contains(fn ($prefix) => str_starts_with(trim(strip_tags((string) $service->content)), $prefix))
            ) {
                $serviceUpdates['description'] = $data['description'];
                $serviceUpdates['content'] = $data['content'];
            }
            if ($serviceUpdates) {
                $service->update($serviceUpdates);
            }

            $seoValues = [
                'meta_title' => $metaTitle ?? ($service->title . ' | Astrologer Kundan Swami'),
                'meta_description' => $metaDescription ?? $service->description,
                'robots_instructions' => 'index, follow',
                'faqs' => $faqs,
            ];
            if ($focusKeyword) {
                $seoValues['focus_keyword'] = $focusKeyword;
            }

            $seo = $service->seoMetadata()->firstOrCreate([], $seoValues);
            if (!$seo->wasRecentlyCreated) {
                $legacySeoTitle = $legacyTitle ? $legacyTitle . ' | Astrologer Kundan Swami' : null;
                if ($seo->meta_title === $service->title . ' | Astrologer Kundan Swami' || ($legacySeoTitle !== null && $seo->meta_title === $legacySeoTitle)) {
                    $seo->update($seoValues);
                } elseif (empty($seo->focus_keyword) && $focusKeyword) {
                    $seo->update(['focus_keyword' => $focusKeyword]);
                }
            }
        }

        $journalCategory = Category::firstOrCreate(
            ['slug' => 'astrology-journal'],
            ['name' => 'Astrology Journal', 'description' => 'General articles about astrology, relationships, and consultation questions.', 'type' => 'blog']
        );

        $posts = [
            [
                'title' => 'What to Expect from a Personal Astrology Consultation',
                'slug' => 'what-to-expect-astrology-consultation',
                'focus_keyword' => 'personal astrology consultation',
                'content' => '<p>A personal astrology consultation begins with the questions you choose to bring. You might be thinking about a relationship, a transition, or a decision that has been on your mind. It is fine to begin with a simple question.</p><h2>A conversation at your pace</h2><p>Your astrologer can explain how a traditional astrology perspective relates to your question. You can ask for clarification, share only the details you are comfortable sharing, and decide what feels useful to you.</p><h2>Guidance for reflection</h2><p>Astrology is an interpretive tradition. A consultation can offer a perspective to consider, but it cannot guarantee future events or make choices for you. You remain the person best placed to decide what next step fits your life.</p>',
                'faqs' => [
                    ['question' => 'Do I need to prepare before an astrology consultation?', 'answer' => 'It can help to think about the questions you want to discuss. You do not need to prepare a long explanation; begin with what feels most important.'],
                    ['question' => 'Does an astrology consultation guarantee an outcome?', 'answer' => 'No. Astrology is interpretive guidance and cannot guarantee a specific future event or another person’s choices.'],
                ],
            ],
            [
                'title' => 'Kundli Matching: A Traditional Compatibility Conversation',
                'slug' => 'kundli-matching-compatibility-conversation',
                'focus_keyword' => 'kundli matching',
                'content' => '<p>Kundli matching is a traditional practice some people use when discussing marriage compatibility. A consultation can help explain the ideas behind a matching and make room for the questions you have about its interpretation.</p><h2>Keep the discussion in perspective</h2><p>Compatibility is shaped by many parts of a relationship, including communication, shared values, and the way people treat one another. A kundli interpretation should not replace those conversations or the people involved making their own choices.</p><h2>Ask what you need to ask</h2><p>If you are considering a consultation, you can ask how birth details are used and what an interpretation can and cannot tell you. Share personal information only when you are comfortable doing so.</p>',
                'faqs' => [
                    ['question' => 'What details may be used for kundli matching?', 'answer' => 'Traditional kundli matching may use birth date, time, and place. Ask the astrologer how the details will be used before sharing them.'],
                    ['question' => 'Can kundli matching decide whether two people should marry?', 'answer' => 'No. It is an interpretive tradition and should not make the decision for the people involved or replace their own judgment.'],
                ],
            ],
            [
                'title' => 'Making Space for Thoughtful Relationship Choices',
                'slug' => 'thoughtful-relationship-choices',
                'focus_keyword' => 'relationship choices',
                'content' => '<p>When a relationship feels uncertain, it can be helpful to slow down and name the questions you are carrying. What do you need to understand? What matters to you? Which conversations have you been putting off?</p><h2>Start with what is in your control</h2><p>You can reflect on your needs, communicate clearly, and decide what boundaries support your wellbeing. No spiritual practice can make choices for another person or replace mutual consent.</p><h2>Seek the support that fits</h2><p>Astrology may be one reflective perspective. Trusted people and qualified professionals can offer other kinds of support. Choose what feels grounded and respectful of everyone involved.</p>',
                'faqs' => [
                    ['question' => 'Can astrology control another person’s feelings?', 'answer' => 'No. Astrologer Kundan Swami does not promise control over another person. Relationship guidance should respect each person’s consent and autonomy.'],
                    ['question' => 'What can I do if a relationship concern is affecting my wellbeing?', 'answer' => 'Consider speaking with someone you trust or an appropriate qualified professional. Astrology guidance is not a substitute for mental health or safety support.'],
                ],
            ],
            [
                'title' => 'Ex Love Back Astrology: A Respectful Guide',
                'slug' => 'ex-love-back-astrology-guide',
                'legacy_content_prefix' => 'People searching for ex love back astrology are often looking for clarity after a breakup.',
                'focus_keyword' => 'ex love back astrology',
                'meta_title' => 'Ex Love Back Astrology: A Respectful Guide | Astrologer Kundan Swami',
                'meta_description' => 'Searching for ex love back astrology? Learn what a consultation can offer, why reconciliation cannot be guaranteed, and why consent matters.',
                'content' => '<p>People searching for ex love back astrology are often looking for clarity after a breakup. It is natural to have questions about what happened, whether to reach out, or how to move forward. Astrology can be one reflective perspective, but it cannot make another person return or guarantee reconciliation.</p><h2>What a relationship consultation can discuss</h2><p>A consultation can give you room to talk through your own concerns, values, and possible next steps. You might ask how traditional astrology interprets a relationship, or how to approach a difficult conversation. You choose what to share and what feels useful to explore.</p><p>Any guidance should keep your choices and wellbeing at the center. It should not promise to control an ex-partner, change their feelings, or override their boundaries. Both people remain free to decide whether they want contact or a relationship.</p><h2>Before you contact an ex</h2><p>Consider what you hope to communicate and whether contact would be welcome. A brief, respectful message can leave space for the other person to respond or not respond. If they have asked for no contact, respect that boundary. Avoid repeated messages, pressure, or sharing private information.</p><p>If the breakup is affecting your sleep, safety, or emotional wellbeing, speak with someone you trust or a qualified professional. A personal astrology consultation is not mental health care, legal advice, or a substitute for emergency support.</p><h2>Questions to ask in an astrology consultation</h2><p>You can ask what an astrologer can and cannot tell you, how your information will be used, and whether any proposed guidance is optional. You should be able to ask questions without pressure to buy a ritual or service. No one can guarantee the actions or feelings of another person.</p><h2>Take time and choose support</h2><p>Before making a decision, write down what you want from a conversation and what boundaries matter to you. Give yourself time to consider your next step. If you contact your ex, make one respectful attempt and accept their answer. Silence or a request for no contact is a boundary to honor.</p><p>Astrology and getting back with an ex are personal topics. Take time to reflect, consider practical support, and make decisions that respect everyone involved. You can read about <a href="/services/love-relationship-guidance">love and relationship consultations</a> or <a href="/contact">send a private enquiry</a> if you want to ask what a session covers.</p>',
                'faqs' => [
                    ['question' => 'Can ex love back astrology guarantee that my ex will return?', 'answer' => 'No. Astrology cannot guarantee reconciliation or determine another person’s choices. A consultation may offer a perspective for reflection, but the decision to reconnect belongs to both people.'],
                    ['question' => 'Can vashikaran or astrology change my ex’s feelings?', 'answer' => 'No service can promise control over another person or override their consent. Any relationship guidance should respect boundaries and personal choice.'],
                    ['question' => 'What should I consider before contacting an ex?', 'answer' => 'Think about whether contact is welcome, keep any message respectful, and honor a request for no contact. If you feel distressed, consider talking with someone you trust or a qualified professional.'],
                ],
            ],
        ];

        foreach ($posts as $data) {
            $faqs = $data['faqs'];
            $legacyContentPrefix = $data['legacy_content_prefix'] ?? null;
            $metaTitle = $data['meta_title'] ?? null;
            $metaDescription = $data['meta_description'] ?? null;
            $focusKeyword = $data['focus_keyword'] ?? null;
            unset($data['faqs']);
            unset($data['meta_title'], $data['meta_description'], $data['focus_keyword'], $data['legacy_content_prefix']);
            $post = Post::firstOrCreate(['slug' => $data['slug']], $data + [
                'category_id' => $journalCategory->id,
                'author_id' => $admin->id,
                'status' => 'published',
                'is_featured' => false,
                'is_pinned' => false,
            ]);
            if ($legacyContentPrefix !== null && str_starts_with(trim(strip_tags((string) $post->content)), $legacyContentPrefix)) {
                $post->update(['content' => $data['content']]);
            }
            $seoValues = [
                'meta_title' => $metaTitle ?? ($post->title . ' | Astrologer Kundan Swami Journal'),
                'meta_description' => $metaDescription ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 155, ''),
                'robots_instructions' => 'index, follow',
                'faqs' => $faqs,
            ];
            if ($focusKeyword) {
                $seoValues['focus_keyword'] = $focusKeyword;
            }

            $seo = $post->seoMetadata()->firstOrCreate([], $seoValues);
            if (!$seo->wasRecentlyCreated) {
                if ($seo->meta_title === $post->title . ' | Astrologer Kundan Swami Journal') {
                    $seo->update($seoValues);
                } elseif (empty($seo->focus_keyword) && $focusKeyword) {
                    $seo->update(['focus_keyword' => $focusKeyword]);
                }
            }
        }

        $pages = [
            'home' => [
                'title' => 'Astrologer Kundan Swami',
                'content' => 'Astrologer Kundan Swami is an astrologer in Ludhiana offering personal consultations for love, marriage, compatibility, and life questions.',
                'legacy_content' => 'Personal astrology consultations for love, marriage, relationships, and life guidance.',
                'meta_title' => 'Astrologer in Ludhiana for Love & Marriage | Astrologer Kundan Swami',
                'legacy_meta_title' => 'Astrologer Kundan Swami | Love, Marriage & Astrology Guidance',
                'meta_description' => 'Looking for an astrologer in Ludhiana? Explore personal guidance for love and marriage problems, kundli matching, vashikaran questions and more.',
                'focus_keyword' => 'astrologer in Ludhiana',
                'faqs' => [
                    ['question' => 'How do I enquire about a consultation?', 'answer' => 'Choose a service and send an enquiry using the contact form. Astrologer Kundan Swami can follow up using the contact details you provide.'],
                    ['question' => 'Does astrology guarantee a specific result?', 'answer' => 'No. Astrology guidance is interpretive and cannot guarantee relationship, marriage, or future outcomes.'],
                ],
            ],
            'about' => [
                'title' => 'About Astrologer Kundan Swami',
                'content' => 'Astrologer Kundan Swami offers personal astrology consultations in a respectful, welcoming setting. Visitors can explore available services and contact the astrologer with questions.',
                'meta_title' => 'About Astrologer Kundan Swami | Astrology in Ludhiana',
                'legacy_meta_title' => 'About Astrologer Kundan Swami',
                'meta_description' => 'Meet Astrologer Kundan Swami, a Ludhiana astrologer offering personal consultations for love, marriage, kundli matching, horoscopes, and relationship questions.',
                'faqs' => [
                    ['question' => 'How are consultations approached?', 'answer' => 'Consultations are shaped around the questions you choose to discuss and use an interpretive astrology perspective.'],
                    ['question' => 'Do I have to share personal details on the website?', 'answer' => 'The enquiry form asks for your name, email, and message. Do not include sensitive details unless you choose to.'],
                ],
            ],
            'contact' => [
                'title' => 'Contact Astrologer Kundan Swami',
                'content' => 'Send a private enquiry about a service or consultation. Share only the information needed for a response.',
                'meta_title' => 'Contact Astrologer Kundan Swami in Ludhiana | Consultations',
                'legacy_meta_title' => 'Contact Astrologer Kundan Swami',
                'meta_description' => 'Contact Astrologer Kundan Swami in Ludhiana about love, marriage, kundli matching, vashikaran, or a personal astrology consultation. Share what feels comfortable.',
                'legacy_meta_description' => 'Contact Astrologer Kundan Swami in Ludhiana to ask about love, marriage, kundli matching, vashikaran, or a personal astrology consultation. Share only what feels comfortable.',
                'faqs' => [
                    ['question' => 'What happens after I send an enquiry?', 'answer' => 'Your message is recorded and routed to the configured contact email. A team member can follow up using the details you provide.'],
                    ['question' => 'What information should I include?', 'answer' => 'Include your name, a way to reply, the service you are interested in, and a short description of your question.'],
                ],
            ],
            'services' => [
                'title' => 'Astrology Services',
                'content' => 'Explore astrology services in Ludhiana for relationships, marriage, kundli matching, horoscopes, and spiritual concerns.',
                'legacy_content' => 'Explore personal astrology consultations for relationships, marriage, kundli matching, horoscopes, and spiritual concerns.',
                'meta_title' => 'Astrology Services in Ludhiana | Astrologer Kundan Swami',
                'legacy_meta_title' => 'Astrology Services | Astrologer Kundan Swami',
                'meta_description' => 'Explore astrology services in Ludhiana for love and marriage questions, kundli matching, vashikaran concerns, and personal horoscope consultations.',
                'focus_keyword' => 'astrology services',
                'faqs' => [
                    ['question' => 'How do I choose a service?', 'answer' => 'Read the service descriptions and choose the topic closest to your question. You can mention your service of interest in the enquiry form.'],
                    ['question' => 'Can I enquire before deciding?', 'answer' => 'Yes. Send a question through the contact form before deciding whether to book a consultation.'],
                ],
            ],
            'blog' => [
                'title' => 'Astrology Journal',
                'content' => 'Articles and notes about astrology, relationships, compatibility, and common consultation questions.',
                'meta_title' => 'Astrology Blog & Journal | Astrologer Kundan Swami',
                'legacy_meta_title' => 'Astrology Journal | Astrologer Kundan Swami',
                'meta_description' => 'Read the Astrologer Kundan Swami astrology blog for articles about relationships, love and marriage questions, kundli matching, and consultation topics.',
                'legacy_meta_description' => 'Read Astrologer Kundan Swami articles about astrology, relationships, love and marriage questions, kundli matching, and consultation topics.',
                'faqs' => [
                    ['question' => 'Are articles a substitute for a personal consultation?', 'answer' => 'No. Articles provide general information and do not offer personalized guidance.'],
                    ['question' => 'Can I ask a question about an article?', 'answer' => 'Yes. Use the contact page and mention the article or topic you are asking about.'],
                ],
            ],
        ];

        foreach ($pages as $slug => $data) {
            $faqs = $data['faqs'];
            unset($data['faqs']);
            $metaTitle = $data['meta_title'];
            $metaDescription = $data['meta_description'];
            $legacyMetaTitle = $data['legacy_meta_title'] ?? null;
            $legacyMetaDescription = $data['legacy_meta_description'] ?? null;
            $legacyContent = $data['legacy_content'] ?? null;
            $focusKeyword = $data['focus_keyword'] ?? null;
            unset($data['meta_title'], $data['meta_description'], $data['legacy_meta_title'], $data['legacy_meta_description'], $data['legacy_content'], $data['focus_keyword']);
            $pageData = $data + ['status' => 'published', 'is_system' => true];

            $page = Page::firstOrCreate(['slug' => $slug], $pageData);

            // Replace only the untouched placeholder text from SampleDataSeeder.
            if (in_array($page->content, [
                'Welcome to our homepage.',
                'Learn more about our company.',
                'Get in touch with us.',
                'Browse our blog categories.',
                'Browse our service categories.',
                'Read our latest posts and announcements.',
                'Discover our premium services.',
            ], true)) {
                $page->update($pageData);
            }
            if ($legacyContent !== null && $page->content === $legacyContent) {
                $page->update(['content' => $pageData['content']]);
            }

            $seoValues = [
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
                'robots_instructions' => 'index, follow',
                'faqs' => $faqs,
            ];
            if ($focusKeyword) {
                $seoValues['focus_keyword'] = $focusKeyword;
            }

            $seo = $page->seoMetadata()->firstOrCreate([], $seoValues);

            if (!$seo->wasRecentlyCreated) {
                if (
                    str_contains((string) $seo->meta_title, 'SEO Title')
                    || ($legacyMetaTitle !== null && $seo->meta_title === $legacyMetaTitle)
                    || ($legacyMetaDescription !== null && $seo->meta_description === $legacyMetaDescription)
                ) {
                    $seo->update($seoValues);
                } elseif (empty($seo->focus_keyword) && $focusKeyword) {
                    $seo->update(['focus_keyword' => $focusKeyword]);
                }
            }

            if ($slug === 'home' && $seo->meta_description === 'Explore personal astrology consultations for relationship, marriage, kundli, and horoscope questions.') {
                $seo->update(['meta_description' => $metaDescription]);
            }
        }

        // Keep the repository's generic demo article out of the live blog.
        \App\Models\Post::where('slug', 'first-post')
            ->where('title', 'First Post')
            ->update(['status' => 'draft']);
    }
}
