<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Service;
use Illuminate\Database\Seeder;

class AstroKundanEditorialContentSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            'love-relationship-guidance' => [
                'description' => 'Explore love problem astrology in Ludhiana through a personal conversation about communication, compatibility, relationship uncertainty, or a breakup.',
                'meta_title' => 'Love Problem Astrology in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Explore love problem astrology in Ludhiana: discuss communication, compatibility, or a breakup in a private consultation. Enquire when ready.',
                'focus_keyword' => 'love problem astrology in Ludhiana',
                'content' => <<<'HTML'
<h2>Love problem astrology in Ludhiana</h2>
<p>When a relationship feels uncertain, it can be difficult to know which question to ask first. This personal astrology consultation gives you room to discuss what is happening and hear a traditional astrology perspective. You choose the topic and decide what feels useful.</p>
<h2>Questions you can bring</h2>
<p>You may want to talk about communication, compatibility, changing expectations, a breakup, or a love marriage problem. You can also ask how an astrology interpretation works and what it can or cannot tell you. You do not need to write a long explanation before you enquire.</p>
<h2>What the conversation can offer</h2>
<p>A session can help you put your questions in order and consider possible next steps. It cannot guarantee reconciliation, determine another person’s feelings, or make a decision for you. Your choices and the other person’s consent remain important.</p>
<h2>How to prepare</h2>
<p>Start with one question you would like to explore. Share only personal details you feel comfortable sharing. If you are considering contacting an ex, think about whether contact would be welcome and respect any request for space or no contact.</p>
<p>For related questions, read our <a href="/blog/ex-love-back-astrology-guide">respectful guide to ex love back astrology</a> or explore <a href="/services/marriage-compatibility">love marriage problem guidance</a>. When you are ready, <a href="/contact">send a private enquiry</a>.</p>
HTML,
                'faqs' => [
                    ['question' => 'What can I discuss in a love problem astrology consultation?', 'answer' => 'You can bring questions about communication, compatibility, a breakup, family expectations, or the direction of a relationship. Share only what you are comfortable discussing.'],
                    ['question' => 'Can astrology guarantee that my ex will return?', 'answer' => 'No. Astrology cannot guarantee reconciliation or decide what another person will choose. A consultation can offer a perspective for reflection.'],
                    ['question' => 'Do I need to share personal details on the enquiry form?', 'answer' => 'No. The form asks for contact details and a short message so Astrologer Kundan Swami can respond. You can decide later whether to share anything else.'],
                ],
            ],
            'marriage-compatibility' => [
                'description' => 'Discuss a love marriage problem in Ludhiana, including compatibility, family expectations, and questions to raise before a decision.',
                'meta_title' => 'Love Marriage Problem in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Discuss a love marriage problem in Ludhiana, including compatibility, family expectations, and questions to raise before a decision.',
                'focus_keyword' => 'love marriage problem in Ludhiana',
                'content' => <<<'HTML'
<h2>Love marriage problem guidance in Ludhiana</h2>
<p>Love and marriage decisions can involve two people, families, values, timing, and different expectations. This consultation gives you a place to talk through the questions that matter to you and hear a traditional astrology perspective on compatibility.</p>
<h2>Topics you may want to explore</h2>
<ul>
<li>How to talk about different expectations for marriage.</li>
<li>Questions about compatibility and shared values.</li>
<li>Family concerns, communication, and possible next steps.</li>
<li>What a traditional astrology reading can and cannot explain.</li>
</ul>
<p>You can begin with one concern, such as how to start a difficult conversation with family. You do not need to have a final decision before you enquire.</p>
<h2>Astrology can inform reflection, not decide for you</h2>
<p>A chart interpretation cannot guarantee that a relationship or marriage will succeed. It cannot replace honest communication, mutual consent, or the judgment of the people involved. Use any reading as one perspective among the practical conversations and information available to you.</p>
<h2>Preparing for a consultation</h2>
<p>Write down the questions you want to ask and share only what feels appropriate. The website form does not request birth details. If you later choose to discuss kundli matching, ask how any birth information will be used before sharing it.</p>
<p>You can also explore <a href="/services/kundli-matching">kundli matching in Ludhiana</a> or <a href="/services/love-relationship-guidance">love relationship guidance</a>. To ask what a session covers, <a href="/contact">contact Astrologer Kundan Swami</a>.</p>
HTML,
                'faqs' => [
                    ['question' => 'What can I discuss about a love marriage problem?', 'answer' => 'You can discuss compatibility questions, family expectations, communication, and the concerns you want to consider before making a decision.'],
                    ['question' => 'Can astrology guarantee that a love marriage will happen?', 'answer' => 'No. A consultation cannot guarantee a marriage outcome or make decisions for the people involved.'],
                    ['question' => 'Do I need to share birth details when I enquire?', 'answer' => 'No. The enquiry form does not ask for birth details. You can first ask how a consultation works and choose what to share later.'],
                ],
            ],
            'kundli-matching' => [
                'description' => 'Explore kundli matching in Ludhiana through a traditional discussion of birth-chart compatibility, marriage questions, and expectations.',
                'meta_title' => 'Kundli Matching in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Explore kundli matching in Ludhiana. Ask how birth-chart compatibility is interpreted, what details may be used, and its limits.',
                'focus_keyword' => 'kundli matching in Ludhiana',
                'content' => <<<'HTML'
<h2>Kundli matching in Ludhiana</h2>
<p>Kundli matching is a traditional astrology practice some people use when discussing marriage compatibility. A consultation can explain how a chart comparison is interpreted and give you space to ask questions about the process.</p>
<h2>What information may be used?</h2>
<p>Traditional chart readings may use a person’s birth date, time, and place. The website enquiry form does not ask for these details. Before sharing them in a consultation, ask what is needed, how it will be used, and whether you are comfortable providing it.</p>
<h2>Questions to ask about a reading</h2>
<ul>
<li>How do you explain the matching process in plain language?</li>
<li>Which parts are interpretation rather than certainty?</li>
<li>What should we consider beyond a chart comparison?</li>
<li>Can I ask questions without being pressured to buy a ritual or remedy?</li>
</ul>
<h2>Compatibility includes more than a chart</h2>
<p>A kundli interpretation cannot make a marriage decision for anyone or guarantee how a relationship will develop. Communication, respect, shared expectations, and each person’s freely made choice matter too. Treat the reading as one traditional perspective, not a substitute for discussing real concerns with each other.</p>
<p>For related questions, see <a href="/services/marriage-compatibility">love marriage problem guidance</a> or read <a href="/blog/kundli-matching-compatibility-conversation">our kundli matching guide</a>. You can <a href="/contact">ask about a consultation</a> before deciding whether to book.</p>
HTML,
                'faqs' => [
                    ['question' => 'What information is used for kundli matching?', 'answer' => 'Traditional kundli matching may use birth date, time, and place. Ask how the details will be used before sharing them.'],
                    ['question' => 'Does kundli matching predict a certain future?', 'answer' => 'No. It is an interpretive tradition and cannot guarantee a future event or decide whether two people should marry.'],
                    ['question' => 'Can I ask questions before sharing birth details?', 'answer' => 'Yes. You can ask what the session covers and what information may be useful before deciding what to share.'],
                ],
            ],
            'personal-horoscope-consultation' => [
                'description' => 'Discuss horoscope questions in a personal astrology consultation in Ludhiana, shaped around the topics you choose to bring.',
                'meta_title' => 'Personal Astrology Consultation | Astrologer Kundan Swami',
                'meta_description' => 'Discuss your horoscope questions in a personal astrology consultation in Ludhiana, shaped around the topics you choose to bring.',
                'focus_keyword' => 'personal astrology consultation in Ludhiana',
                'content' => <<<'HTML'
<h2>Personal astrology consultation in Ludhiana</h2>
<p>A personal horoscope consultation starts with the questions you choose to bring. You may want to discuss a relationship, a change in direction, or a general question about your horoscope. The conversation can be shaped around your interests.</p>
<h2>Choose what you want to explore</h2>
<p>Before you enquire, it can help to name one or two topics. You can ask for an explanation of an astrological interpretation, request clarification, or decide that a subject is not something you want to discuss. You remain free to choose what to share.</p>
<h2>What to expect</h2>
<p>The consultation offers a traditional interpretive perspective for reflection. It is not a certain prediction, medical or mental-health care, legal advice, or a substitute for professional support. No particular event or outcome is guaranteed.</p>
<h2>Start with a question</h2>
<p>You do not need special astrology knowledge or a long explanation. Use the <a href="/contact">private enquiry form</a> to ask what the session covers. For chart-related questions, you can also read about <a href="/services/kundli-matching">kundli matching</a> or explore <a href="/services/love-relationship-guidance">relationship guidance</a>.</p>
HTML,
                'faqs' => [
                    ['question' => 'Can I ask about more than one topic?', 'answer' => 'You can mention the topics you would like to discuss when you enquire so the consultation can be planned around your questions.'],
                    ['question' => 'Do I need to know astrology before a consultation?', 'answer' => 'No. You can ask for an explanation in clear language and request clarification whenever something is unclear.'],
                    ['question' => 'Are horoscope readings guaranteed predictions?', 'answer' => 'No. A horoscope consultation is interpretive guidance and cannot guarantee future events.'],
                ],
            ],
            'vashikaran-guidance' => [
                'description' => 'Ask about vashikaran concerns in Ludhiana through an astrology conversation focused on your own choices, boundaries, and consent.',
                'meta_title' => 'Vashikaran Guidance in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Ask about vashikaran concerns in Ludhiana through a respectful astrology consultation focused on your choices, boundaries, and consent.',
                'focus_keyword' => 'vashikaran guidance in Ludhiana',
                'content' => <<<'HTML'
<h2>Vashikaran concerns and relationship questions</h2>
<p>People search for vashikaran for different reasons, often when they feel worried about a relationship or wish they could change a difficult situation. This consultation is a place to discuss your concern through a traditional astrology perspective and consider choices that remain yours.</p>
<h2>Keep consent and personal choice at the center</h2>
<p>No service can promise control over another person, make someone return, or change another person’s feelings. Any relationship guidance should respect boundaries and the right of each person to decide for themselves. A consultation cannot guarantee a particular result.</p>
<h2>Questions you can ask</h2>
<ul>
<li>What does this consultation cover, and what does it not cover?</li>
<li>What practical steps are within my control?</li>
<li>Is any proposed activity optional, and are there any costs?</li>
</ul>
<p>You should be able to ask questions without pressure to purchase a ritual or remedy. If a situation involves fear, coercion, or immediate safety concerns, seek help from someone you trust or an appropriate local professional.</p>
<p>You may also explore <a href="/services/love-relationship-guidance">love problem guidance</a> or <a href="/services/marriage-compatibility">marriage questions</a>. <a href="/contact">Send an enquiry</a> to ask what a session involves.</p>
HTML,
                'faqs' => [
                    ['question' => 'Does vashikaran guarantee influence over another person?', 'answer' => 'No. Astrologer Kundan Swami does not promise control over another person or outcomes that override their consent.'],
                    ['question' => 'What is the focus of this consultation?', 'answer' => 'The conversation focuses on your questions, circumstances, and choices within your own relationships.'],
                    ['question' => 'Will I be pressured to buy a ritual or remedy?', 'answer' => 'You should be able to ask questions without pressure. No guaranteed result or purchase is promised on this page.'],
                ],
            ],
            'negative-energy-guidance' => [
                'description' => 'Discuss black magic or negative energy concerns in a calm astrology consultation in Ludhiana. No diagnosis or result is guaranteed.',
                'meta_title' => 'Black Magic Concerns in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Discuss black magic or negative energy concerns in a calm astrology consultation in Ludhiana. No diagnosis or result is guaranteed.',
                'focus_keyword' => 'black magic concerns in Ludhiana',
                'content' => <<<'HTML'
<h2>Discuss black magic and negative energy concerns</h2>
<p>When something feels unsettling, you may want a calm place to explain what is worrying you. This consultation gives you space to discuss spiritual or negative energy concerns through a traditional astrology perspective, without being judged for asking questions.</p>
<h2>What a consultation can and cannot do</h2>
<p>A reading cannot prove that black magic or another supernatural cause is affecting you, diagnose a health condition, or guarantee a result. It can help you describe your concern and consider practical next steps that feel appropriate to you.</p>
<h2>Ask questions before agreeing to anything</h2>
<p>You can ask what a session involves, whether any suggested activity is optional, and whether there are costs before deciding. You should never feel pressured to buy a remedy or make a decision on the spot.</p>
<h2>Look after your wellbeing</h2>
<p>If you feel unsafe, overwhelmed, or distressed, talk with someone you trust or an appropriately qualified professional. Astrology is not a substitute for health, mental-health, legal, or emergency support.</p>
<p>For a broader conversation, explore <a href="/services/personal-horoscope-consultation">personal astrology guidance</a> or <a href="/services/love-relationship-guidance">relationship questions</a>. When ready, <a href="/contact">send a private enquiry</a>.</p>
HTML,
                'faqs' => [
                    ['question' => 'Can a consultation prove that black magic has affected me?', 'answer' => 'No. A consultation cannot establish a supernatural cause as fact or provide a guaranteed diagnosis.'],
                    ['question' => 'Will I be required to purchase a ritual or remedy?', 'answer' => 'No purchase or guaranteed result is promised on this page. Ask about any suggestion and its cost before deciding.'],
                    ['question' => 'What if I feel frightened or unsafe?', 'answer' => 'Talk with someone you trust or an appropriate qualified professional. Seek local emergency support if there is immediate danger.'],
                ],
            ],
        ];

        foreach ($services as $slug => $content) {
            $service = Service::where('slug', $slug)->first();
            if (!$service) {
                continue;
            }

            $service->update([
                'description' => $content['description'],
                'content' => $content['content'],
            ]);
            $service->seoMetadata()->updateOrCreate([], [
                'meta_title' => $content['meta_title'],
                'meta_description' => $content['meta_description'],
                'focus_keyword' => $content['focus_keyword'],
                'robots_instructions' => 'index, follow',
                'faqs' => $content['faqs'],
            ]);
        }

        $posts = [
            'what-to-expect-astrology-consultation' => [
                'meta_title' => 'Astrology Consultation: What to Expect | Astrologer Kundan Swami',
                'meta_description' => 'Learn what happens in a personal astrology consultation, how to prepare, what details to share, and what guidance can and cannot promise.',
                'focus_keyword' => 'personal astrology consultation',
                'content' => <<<'HTML'
<p>A personal astrology consultation gives you time to talk about a question that matters to you. You can ask how a traditional astrology perspective relates to your situation, request a clear explanation, and decide which parts feel useful. You do not need to arrive with a perfect question or a complete story.</p>
<h2>What happens in a personal astrology consultation?</h2>
<p>The conversation begins with the topics you choose to bring. For example, you might want to discuss a relationship question, a change in plans, or what a horoscope reading can explain. You can ask the astrologer to clarify unfamiliar terms instead of feeling that you need to understand them in advance.</p>
<h2>How can you prepare?</h2>
<p>Write down one or two questions you want to explore. A short note can help you stay focused if you feel nervous. You can also decide which details you would rather keep private. If you are unsure whether something is needed, ask before sharing it.</p>
<h2>What information might be useful?</h2>
<p>Some traditional horoscope or kundli interpretations may refer to birth date, time, and place. The website enquiry form does not ask for birth details. Before sharing them in a consultation, ask why they are needed and how they will be used. You can choose not to provide information you are uncomfortable sharing.</p>
<h2>What questions should you ask?</h2>
<ul>
<li>How will you interpret this question through traditional astrology?</li>
<li>Which parts are interpretation rather than a certain prediction?</li>
<li>What information is needed, and can I ask without sharing it?</li>
<li>Are any suggested activities optional, and are there costs?</li>
</ul>
<h2>What should a consultation not promise?</h2>
<p>A reading cannot guarantee future events, a relationship outcome, or another person’s choices. It should not pressure you to make a decision or buy a ritual or remedy. A useful conversation leaves room for questions, uncertainty, and your own judgment.</p>
<h2>A simple way to get more from the conversation</h2>
<p>At the start, explain what you hope to understand and what kind of answer would be useful to you. If the discussion covers several subjects, bring it back to your main question so you leave with a clear summary. You might note the interpretation, any assumptions behind it, and the practical choices still available to you. These notes are for your own reflection; you do not have to act on every suggestion.</p>
<p>Before finishing, check that you understood any unfamiliar terms. Ask whether the astrologer is describing a traditional belief, a personal interpretation, or a practical suggestion. If a statement sounds definite, ask what uncertainty remains. It is reasonable to take time after the session rather than deciding immediately.</p>
<h2>Choosing a consultation that feels comfortable</h2>
<p>Look for clear information about the session format, duration, price, and how to contact the service. You should be able to ask about these basics before booking. Decide in advance what information you want to share, and keep sensitive details about yourself or other people private unless you understand why they are requested. If the conversation stops feeling comfortable, you can pause or end it.</p>
<p>Afterwards, separate the interpretation from the decision. Ask yourself whether the conversation helped you think more clearly, what you still need to learn, and who else could offer relevant support. An astrology session is one optional way to reflect; the final choice remains yours.</p>
<h2>When another kind of support may help</h2>
<p>Astrology is an interpretive tradition, not medical, mental-health, legal, or emergency care. If a concern is affecting your wellbeing or safety, speak with someone you trust or an appropriately qualified professional. People in India can find official mental-health support information at <a href="https://telemanas.mohfw.gov.in/" rel="noopener noreferrer">Tele-MANAS</a>.</p>
<p>To explore a horoscope question, see <a href="/services/personal-horoscope-consultation">personal astrology consultation in Ludhiana</a> or <a href="/services/kundli-matching">kundli matching</a>. You can <a href="/contact">ask a question before deciding</a> whether to enquire further.</p>
HTML,
                'faqs' => [
                    ['question' => 'Do I need to prepare before an astrology consultation?', 'answer' => 'It can help to write down the questions you want to discuss. You do not need a long explanation or prior astrology knowledge.'],
                    ['question' => 'Do I have to share birth details?', 'answer' => 'No. Ask why any details are needed before sharing them, and provide only what you are comfortable sharing.'],
                    ['question' => 'Does an astrology consultation guarantee an outcome?', 'answer' => 'No. Astrology is interpretive and cannot guarantee future events or another person’s choices.'],
                ],
            ],
            'kundli-matching-compatibility-conversation' => [
                'meta_title' => 'Kundli Matching: What Couples Should Know',
                'meta_description' => 'Learn what kundli matching can discuss, which birth details may be used, and why compatibility is broader than a chart reading.',
                'focus_keyword' => 'kundli matching for marriage',
                'content' => <<<'HTML'
<p>Kundli matching is a traditional practice some people use when discussing marriage compatibility. A reading can offer one way to talk about a match, but it cannot decide whether two people should marry or predict everything about their future together.</p>
<h2>What does kundli matching mean?</h2>
<p>Kundli matching compares birth-chart details through a traditional astrology framework. Different practitioners may explain the framework in different ways, so it is reasonable to ask what a particular interpretation means in plain language before drawing conclusions from it.</p>
<h2>Which details may be requested?</h2>
<p>Traditional chart matching may use birth date, time, and place for each person. If you are asked for these details, you can ask why they are needed, how they will be used, and whether they will be stored. The website enquiry form does not request birth information.</p>
<h2>What can a reading tell you?</h2>
<p>A reading can explain the ideas behind a traditional compatibility interpretation. It cannot guarantee a marriage, establish whether a relationship will succeed, or make the decision for the people involved. Treat it as one perspective rather than a final verdict.</p>
<h2>What should couples discuss beyond a chart?</h2>
<p>Compatibility is also experienced through daily communication, respect, shared expectations, and how each person handles disagreement. For example, a couple may want to discuss where they plan to live, family involvement, work, finances, or their expectations of married life. These practical conversations are important regardless of whether a chart is consulted.</p>
<p>It can help to discuss these subjects one at a time instead of treating them as a single pass-or-fail test. Ask each other what matters most, where you are flexible, and what would need more thought. Listen for differences in expectations as well as areas of agreement. A respectful conversation makes room for either person to say they need time.</p>
<h2>How to use a compatibility reading thoughtfully</h2>
<p>If you choose to consult an astrologer, ask for the method and interpretation in language both people understand. Treat a chart observation as a prompt for conversation, not evidence that a person has a fixed character or that a relationship must succeed or fail. Each partner should be free to ask questions, disagree, and decide whether the interpretation is relevant to their lives.</p>
<p>Consider writing down three things before the session: the question you both want to explore, information you are comfortable sharing, and practical topics you still need to discuss. Afterwards, note what was actually clarified and what remains uncertain. A reading cannot replace a conversation between the people who will build the relationship.</p>
<h2>Privacy and shared decisions</h2>
<p>Birth details and relationship stories can be personal. Agree together about what you want to disclose, and ask how any information will be handled. Neither family pressure nor an astrological score should remove either person’s ability to make a free decision. If one partner does not want a reading, talk about that preference directly and respectfully.</p>
<h2>Questions to ask before a consultation</h2>
<ul>
<li>How do you explain the method and its limitations?</li>
<li>Can we ask questions or disagree with an interpretation?</li>
<li>Will our details be kept private, and how can we ask for their removal?</li>
<li>Are any additional services or remedies optional?</li>
</ul>
<p>Make the decision together, without pressure. You can read about <a href="/services/kundli-matching">kundli matching in Ludhiana</a>, consider <a href="/services/marriage-compatibility">marriage compatibility questions</a>, or <a href="/contact">ask what a consultation involves</a>.</p>
HTML,
                'faqs' => [
                    ['question' => 'What details may be used for kundli matching?', 'answer' => 'Traditional matching may use birth date, time, and place. Ask how the details will be used before sharing them.'],
                    ['question' => 'Can kundli matching decide whether we should marry?', 'answer' => 'No. A chart interpretation cannot make that decision for you or replace conversations between the people involved.'],
                    ['question' => 'Does kundli matching guarantee compatibility?', 'answer' => 'No. It is a traditional interpretive practice, not a guarantee of how a relationship will develop.'],
                ],
            ],
            'thoughtful-relationship-choices' => [
                'meta_title' => 'Relationship Choices: A Thoughtful Guide | Astrologer Kundan Swami',
                'meta_description' => 'Explore relationship choices with reflection prompts, practical questions, respectful boundaries, and ways to seek support when needed.',
                'focus_keyword' => 'relationship choices',
                'content' => <<<'HTML'
<p>When a relationship feels uncertain, it can help to slow down before choosing what to do next. Start by naming the question you are trying to answer, what matters to you, and what information or conversation might help. You do not have to solve everything at once.</p>
<h2>Separate what you know from what you fear</h2>
<p>Write down the situation as you understand it, then note what you are assuming or still need to ask. For example, if a message has not received a reply, the fact is that there has been no reply yet; the reason may still be unknown. This can help you avoid treating a guess as a certainty.</p>
<h2>Identify the choices that are yours</h2>
<p>You can decide what you want to communicate, when you are ready to talk, and which boundaries you need. You cannot choose another person’s feelings or response. Respecting both people’s autonomy can make a difficult conversation clearer, even when the answer is not the one you hoped for.</p>
<h2>Prepare for a conversation</h2>
<p>Choose one point you want the other person to understand. Use direct language, ask an open question, and leave time to listen. If emotions are high, you can pause and return to the conversation later. A respectful conversation does not require you to agree; it does require space for each person to speak freely.</p>
<p>You might prepare by writing a short opening sentence, the question you want to ask, and the boundary you need to communicate. For instance, you can explain what you observed, how it affected you, and what you would like to understand. Avoid trying to settle every disagreement in one discussion. If the other person is not ready to talk, agree on whether and when to revisit it instead of forcing an answer.</p>
<h2>Make room for more than one outcome</h2>
<p>Before a difficult conversation, consider what you will do if you receive a clear yes, a no, or no answer at all. Thinking through these possibilities can help you respond in a way that reflects your values. You can seek clarity while accepting that another person may not share your wishes. A decision is more grounded when it accounts for both hope and the information you actually have.</p>
<h2>Use astrology as one perspective</h2>
<p>Some people use astrology to reflect on relationships or compatibility. A traditional reading can be discussed as an interpretive viewpoint, but it cannot guarantee a result, prove what another person feels, or replace honest communication. Your decision should also account for your experience and the facts you can observe.</p>
<h2>Notice pressure and protect your boundaries</h2>
<p>Be cautious of anyone promising to control a partner, guarantee reconciliation, or requiring an urgent purchase. You can ask for clear information and take time before deciding. If you feel unsafe or someone ignores your boundaries, seek help from a trusted person or an appropriate professional.</p>
<p>Healthy boundaries can be specific: how often you are comfortable communicating, what topics you do not want to discuss, or what you will do if a conversation becomes disrespectful. You can change a boundary when circumstances change, but you do not owe someone immediate access to you. If you are worried about your safety, prioritize practical support and contact people or services equipped to help.</p>
<h2>A short reflection exercise</h2>
<p>Take a few minutes to write four notes: what happened, what you feel, what you need, and what action is within your control. Keep interpretations and assumptions separate from observable facts. Then choose one small next step, such as asking for a conversation, taking time to reflect, or speaking with someone you trust. You can return to the question later; a decision made under pressure is not the only available option.</p>
<h2>When to reach for additional support</h2>
<p>If relationship stress is affecting your day-to-day wellbeing, support from a qualified counsellor or mental-health professional may be useful. India’s Ministry of Health provides information about <a href="https://telemanas.mohfw.gov.in/" rel="noopener noreferrer">Tele-MANAS</a>. Astrology is not a substitute for professional or emergency support.</p>
<p>For a traditional astrology perspective, explore <a href="/services/love-relationship-guidance">love relationship guidance</a> or read <a href="/blog/ex-love-back-astrology-guide">our guide to questions about an ex</a>. You can also <a href="/contact">ask about a consultation</a>.</p>
HTML,
                'faqs' => [
                    ['question' => 'Can astrology control another person’s feelings?', 'answer' => 'No. Astrology cannot control another person or override their consent.'],
                    ['question' => 'How can I make a difficult relationship conversation clearer?', 'answer' => 'Choose one point to discuss, speak directly, ask an open question, and make room for the other person to answer freely.'],
                    ['question' => 'What if relationship stress is affecting my wellbeing?', 'answer' => 'Consider speaking with someone you trust or an appropriately qualified professional. Astrology is not a substitute for mental-health or emergency support.'],
                ],
            ],
            'ex-love-back-astrology-guide' => [
                'meta_title' => 'Ex Love Back Astrology: A Respectful Guide',
                'meta_description' => 'Searching for ex love back astrology? Learn what a consultation can offer, why reconciliation cannot be promised, and how to respect boundaries.',
                'focus_keyword' => 'ex love back astrology',
                'content' => <<<'HTML'
<p>People searching for ex love back astrology may be hoping for reassurance after a breakup. It is understandable to have questions about what happened or whether to reach out. Astrology can be one reflective perspective, but it cannot make another person return or guarantee reconciliation.</p>
<h2>What can a relationship consultation discuss?</h2>
<p>You can talk through your own questions, values, and possible next steps. For example, you might want to think about what you would say if you contacted your ex, or whether you are ready to hear an answer you may not expect. A consultation should leave the decision with you.</p>
<h2>What astrology cannot promise</h2>
<p>No chart reading, ritual, or spiritual service can guarantee that an ex will return, change their feelings, or agree to restart a relationship. Be cautious of claims that promise control over another person or demand urgent payment to secure a particular outcome.</p>
<h2>Before you contact an ex</h2>
<p>Consider whether contact would be welcome and what you hope to communicate. If the person has asked you not to contact them, respect that boundary. If there is no such request and you decide to reach out, a short, respectful message can leave them free to respond or not respond. Avoid repeated messages, pressure, or sharing private information.</p>
<p>It may help to draft the message and wait before sending it. Ask yourself whether it communicates one clear point, whether you would be comfortable if there were no reply, and whether it respects the other person’s privacy. Avoid using friends or new accounts to get around a request for no contact. If you decide not to reach out, that is also a valid choice.</p>
<h2>Think through what reconciliation would require</h2>
<p>Missing someone and being ready to restart a relationship are different things. If both people are open to talking, consider what led to the breakup, what would need to change, and whether trust and communication can be rebuilt. These questions are about real experiences and mutual willingness; a horoscope cannot answer them on another person’s behalf.</p>
<p>You can make a small plan for your own wellbeing while the future is uncertain. Keep normal routines where possible, spend time with supportive people, and avoid making major decisions solely to obtain a promised outcome. You deserve clear information about any service you consider, including its price and limits.</p>
<h2>Questions to ask before an astrology session</h2>
<ul>
<li>What will this consultation cover, and what can it not tell me?</li>
<li>How will any personal or birth information be used?</li>
<li>Are all suggested activities optional, and what are the costs?</li>
<li>Can I take time to think before deciding what to do?</li>
</ul>
<p>You should be able to ask questions without pressure to buy a ritual or remedy. You also do not need to share details about your ex that you are not comfortable providing.</p>
<h2>Keep your wellbeing in view</h2>
<p>Give yourself time to reflect and talk with someone you trust. If the breakup is affecting your wellbeing, support from an appropriately qualified professional may help. People in India can find official mental-health support information at <a href="https://telemanas.mohfw.gov.in/" rel="noopener noreferrer">Tele-MANAS</a>. Astrology is not mental-health, legal, or emergency care.</p>
<h2>Choose a next step that respects everyone</h2>
<p>Write down what you hope for, what boundaries matter, and what you can control. A reading can offer a traditional perspective, but both people remain free to choose whether they want contact or a relationship. A respectful next step must leave room for that freedom.</p>
<p>If you want to understand what a session covers, read about <a href="/services/love-relationship-guidance">love and relationship consultations</a> or <a href="/contact">send a private enquiry</a>. This article is general information, not personalized advice or a prediction.</p>
HTML,
                'faqs' => [
                    ['question' => 'Can ex love back astrology guarantee that my ex will return?', 'answer' => 'No. Astrology cannot guarantee reconciliation or determine another person’s choices.'],
                    ['question' => 'Can vashikaran or astrology change my ex’s feelings?', 'answer' => 'No service can promise control over another person or override their consent.'],
                    ['question' => 'What should I consider before contacting an ex?', 'answer' => 'Consider whether contact is welcome, communicate respectfully, and honor a request for no contact.'],
                    ['question' => 'What if the breakup is affecting my wellbeing?', 'answer' => 'Talk with someone you trust or an appropriately qualified professional. Astrology is not mental-health or emergency care.'],
                ],
            ],
        ];

        foreach ($posts as $slug => $content) {
            $post = Post::where('slug', $slug)->first();
            if (!$post) {
                continue;
            }

            $post->update(['content' => $content['content']]);
            $post->seoMetadata()->updateOrCreate([], [
                'meta_title' => $content['meta_title'],
                'meta_description' => $content['meta_description'],
                'focus_keyword' => $content['focus_keyword'],
                'robots_instructions' => 'index, follow',
                'faqs' => $content['faqs'],
            ]);
        }

        $about = Page::where('slug', 'about')->first();
        if ($about) {
            $about->seoMetadata()->updateOrCreate([], [
                'meta_title' => 'About Astrologer Kundan Swami | Astrology in Ludhiana',
                'meta_description' => 'Learn about Astrologer Kundan Swami’s personal astrology consultations in Ludhiana, the topics you can discuss, and a respectful, listening-first approach.',
                'focus_keyword' => 'astrologer in Ludhiana',
                'robots_instructions' => 'index, follow',
                'faqs' => [
                    ['question' => 'How are consultations approached?', 'answer' => 'A conversation begins with the questions you choose to discuss and uses a traditional interpretive astrology perspective.'],
                    ['question' => 'Do I have to share personal details on the website?', 'answer' => 'The enquiry form asks for your name, email, and message, with an optional phone number. Do not include details you are not comfortable sharing.'],
                    ['question' => 'Does Astrologer Kundan Swami claim that astrology guarantees outcomes?', 'answer' => 'No. The site describes astrology as interpretive guidance and does not promise a particular result.'],
                ],
            ]);
        }

        $archiveMetadata = [
            'blog-category' => [
                'meta_title' => 'Astrology Articles & Relationship Guides | Astrologer Kundan Swami',
                'meta_description' => 'Read astrology guides on personal consultations, kundli matching, relationships, marriage questions, and thoughtful next steps from Astrologer Kundan Swami.',
                'focus_keyword' => 'astrology articles',
                'faqs' => [
                    ['question' => 'What topics do these astrology articles cover?', 'answer' => 'The articles discuss personal consultations, kundli matching, relationship choices, and questions people may have after a breakup.'],
                    ['question' => 'Do these articles predict individual outcomes?', 'answer' => 'No. They provide general information and do not predict a specific person’s future or relationship outcome.'],
                    ['question' => 'How can I explore a question related to my situation?', 'answer' => 'Read a relevant article, explore a consultation service, or contact Astrologer Kundan Swami with a question before deciding whether to enquire.'],
                ],
            ],
            'service-category' => [
                'meta_title' => 'Astrology Consultation Services in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Explore personal astrology consultations in Ludhiana for relationship questions, marriage compatibility, kundli matching, and horoscope guidance.',
                'focus_keyword' => 'astrology consultation services in Ludhiana',
                'faqs' => [
                    ['question' => 'Which topics can I discuss in a consultation?', 'answer' => 'You can explore relationship or marriage questions, kundli matching, a personal horoscope consultation, or concerns about negative energy.'],
                    ['question' => 'Does an astrology consultation guarantee a result?', 'answer' => 'No. Astrology is interpretive and cannot guarantee an outcome or determine another person’s choices.'],
                    ['question' => 'How do I ask about a consultation?', 'answer' => 'Choose a service that fits your question or use the contact form to ask what a consultation involves.'],
                ],
            ],
        ];

        foreach ($archiveMetadata as $slug => $metadata) {
            $archivePage = Page::where('slug', $slug)->first();
            if (!$archivePage) {
                continue;
            }

            $archivePage->seoMetadata()->updateOrCreate([], [
                'meta_title' => $metadata['meta_title'],
                'meta_description' => $metadata['meta_description'],
                'focus_keyword' => $metadata['focus_keyword'],
                'robots_instructions' => 'index, follow',
                'faqs' => $metadata['faqs'],
            ]);
        }

        $categoryMetadata = [
            'astrology-journal' => [
                'meta_title' => 'Astrology Articles & Relationship Guides | Astrologer Kundan Swami',
                'meta_description' => 'Browse practical astrology articles about consultations, kundli matching, relationship questions, marriage, and thoughtful personal choices.',
                'focus_keyword' => 'astrology articles and relationship guides',
                'faqs' => [
                    ['question' => 'What will I find in the astrology journal?', 'answer' => 'The journal brings together general guides about consultations, kundli matching, relationships, and marriage questions.'],
                    ['question' => 'Are the articles personal predictions?', 'answer' => 'No. They offer general information and do not predict an individual outcome.'],
                    ['question' => 'Where can I ask about a personal question?', 'answer' => 'Explore a relevant service or use the contact page to ask what a consultation involves.'],
                ],
            ],
            'astrology-guidance' => [
                'meta_title' => 'Astrology Services in Ludhiana | Astrologer Kundan Swami',
                'meta_description' => 'Explore personal astrology consultations in Ludhiana for relationship questions, marriage compatibility, kundli matching, and horoscope guidance.',
                'focus_keyword' => 'astrology services in Ludhiana',
                'faqs' => [
                    ['question' => 'What consultation topics are available?', 'answer' => 'Topics include relationships, marriage compatibility, kundli matching, personal horoscope questions, and concerns about negative energy.'],
                    ['question' => 'Can a service guarantee a relationship or marriage outcome?', 'answer' => 'No. Astrology is interpretive and cannot guarantee an outcome or determine another person’s choices.'],
                    ['question' => 'How do I ask about a service?', 'answer' => 'Open the service page that fits your question or contact Astrologer Kundan Swami to ask what a consultation involves.'],
                ],
            ],
        ];

        foreach ($categoryMetadata as $slug => $metadata) {
            $category = Category::where('slug', $slug)->first();
            if (!$category) {
                continue;
            }

            $category->seoMetadata()->updateOrCreate([], [
                'meta_title' => $metadata['meta_title'],
                'meta_description' => $metadata['meta_description'],
                'focus_keyword' => $metadata['focus_keyword'],
                'robots_instructions' => 'index, follow',
                'faqs' => $metadata['faqs'],
            ]);
        }

        $privacyContent = <<<'HTML'
<p><strong>Last updated: 12 December 2026.</strong> This notice explains what information the Astrologer Kundan Swami website collects when you make an enquiry and how it is used.</p>
<h2>Who operates this website?</h2>
<p>This website presents astrology consultation services under the name Astrologer Kundan Swami in Ludhiana, Punjab, India. For a question about this notice or your enquiry information, email <a href="mailto:astrokundansharma@gmail.com">astrokundansharma@gmail.com</a>.</p>
<h2>Information collected through the enquiry form</h2>
<p>When you send an enquiry, the form asks for your name, email address, and message. Phone number and subject are optional. The form also includes a source label so the enquiry can be identified as coming from the website. The application records the IP address associated with the request.</p>
<p>Please do not include birth details or other sensitive information unless you have first decided that you want to share it.</p>
<h2>Why the information is used</h2>
<p>The details are used to receive, review, and respond to your enquiry. The enquiry is stored in the website’s contact-lead system so it can be followed up. If email notifications are enabled, relevant enquiry details may also be sent to the address configured by the site operator through the configured email provider.</p>
<h2>Storage, access, and retention</h2>
<p>Enquiry records are stored in the website application database and are available to people authorized to manage enquiries. The website does not currently configure automatic deletion of enquiry records. An authorized administrator can remove a record; contact us using the email above if you want to request access, correction, or deletion of your enquiry information. Some records may need to be retained where required by law or for legitimate site administration.</p>
<h2>Cookies, analytics, and outside links</h2>
<p>The website uses session technology needed to operate its pages and administrative features. Analytics and advertising scripts are not enabled in the current website configuration. If that changes, this notice should be updated before those tools are activated. Social media and map links take you to other services, which have their own privacy practices.</p>
<h2>How to contact us</h2>
<p>For a privacy question or a request about information you submitted, email <a href="mailto:astrokundansharma@gmail.com">astrokundansharma@gmail.com</a> and include enough detail for us to locate the enquiry. Do not email passwords or payment details.</p>
HTML;

        $privacyPage = Page::updateOrCreate(
            ['slug' => 'privacy-policy'],
            [
                'title' => 'Privacy Policy',
                'content' => $privacyContent,
                'status' => 'published',
                'is_system' => false,
            ]
        );

        $privacyPage->seoMetadata()->updateOrCreate([], [
            'meta_title' => 'Privacy Policy | Astrologer Kundan Swami Website',
            'meta_description' => 'Learn what information Astrologer Kundan Swami collects through the enquiry form, how it is used, and how to contact us about your personal data.',
            'focus_keyword' => 'Astrologer Kundan Swami privacy policy',
            'robots_instructions' => 'index, follow',
            'faqs' => [
                ['question' => 'What information does the enquiry form collect?', 'answer' => 'It asks for your name, email, and message, with optional phone and subject fields. The application also records the request IP address.'],
                ['question' => 'How can I request a change or deletion?', 'answer' => 'Email astrokundansharma@gmail.com and provide enough information for the site operator to locate your enquiry.'],
                ['question' => 'Does the current site use analytics or advertising scripts?', 'answer' => 'They are not enabled in the current website configuration. If that changes, this notice should be updated before activation.'],
            ],
        ]);
    }
}
