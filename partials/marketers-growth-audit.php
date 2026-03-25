    <main id="app" class="mga__app bg-black logo logo-light" aria-live="polite"></main>

    <div id="lead-form-server" style="display:none;">
      <?php echo do_shortcode( get_sub_field( 'form_shortcode' ) ); ?>
    </div>

    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    <script>
      // Quiz schema
      const QUIZ = [
      { key: 'brand', title: 'Brand', questions: [
        'You have a clearly defined brand positioning and customer value proposition.',
        'Your brand vision, mission, purpose, promise and values are well-known across the business and frequently guide and influence decision-making.',
        'Your visual and verbal identity is established and consistent across all communications and touchpoints.',
        'You clearly understand who you’re for (key audiences) and have strong understanding of their challenges, needs and ambitions.',
        'Your market position, brand awareness and perception are tracked and measured constantly.'
      ]},
      { key: 'campaigns', title: 'Campaigns & Comms', questions: [
        'You balance long-term brand building campaigns, with short-term performance focused activities.',
        'You run various integrated campaigns/activity throughout a year, with clear objectives, audiences and media budgets.',
        'You experiment with different channels, testing and learning what works best for your business.',
        'Your campaigns are always distinctive against competitors and stand out in your category.',
        'You track and report on all campaign activity beyond vanity metrics – aligned to business goals.'
      ]},
      { key: 'social', title: 'Social media, creators & community', questions: [
        'You have a strategic social strategy – with clear content pillars, goals and purpose per channel.',
        'Your social content is developed with channel behaviour and preferences in mind.',
        'You actively feature and partner with leading creators in your category.',
        'You integrate those influencer partners and creative collaborators across other areas of the business.',
        'Your social media communities are consistently managed and rewarded for loyalty and engagement – creating brand advocacy and salience.'
      ]},
      { key: 'content', title: 'Content & eCRM', questions: [
        'You have a documented content strategy and editorial cadence – across multiple channels.',
        'Your content is effectively repurposed across multiple channels.',
        'You measure content performance against clear goals – to understand what is resonating and why.',
        'You have a robust, always-on eCRM presence – with positive engagement from your database.',
        'You use customer segmentation and personalization effectively in your strategies and content.'
      ]},
      { key: 'digital', title: 'Digital & Web', questions: [
        'Your website is an accurate representation of your brand.',
        'Your website is fast, accessible, and optimised to capture demand through clear user journeys.',
        'You regularly revisit UX, design and copy to continually optimise on-page experiences.',
        'You track behaviour, events and conversions accurately (e.g. GA4).',
        'Your website deploys Generative Engine Optimisation (GEO) so LLMs and AI-powered search engines can accurately capture and represent your business in queries.'
      ]}
    ];



    // Map numeric % to the doc's ranges
    function bandKeyFor(scorePct) {
      if (scorePct <= 25) return 'r0_25';
      if (scorePct <= 50) return 'r26_50';
      if (scorePct <= 75) return 'r51_75';
      if (scorePct <= 90) return 'r76_90';
      return 'r91_100'; // 91–100
    }

    // Format quiz title with orange highlights
    function getQuizTitle(stepIndex) {
      const titles = {
        0: { text: 'WHEN IT COMES TO YOUR BRAND', highlight: 'BRAND' },
        1: { text: 'THINKING ABOUT YOUR CAMPAIGNS & COMMS', highlight: 'CAMPAIGNS & COMMS' },
        2: { text: 'NOW YOUR SOCIAL MEDIA ACTIVITY', highlight: 'SOCIAL MEDIA' },
        3: { text: 'WHEN LOOKING AT YOUR CONTENT & eCRM', highlight: 'CONTENT & eCRM' },
        4: { text: 'AND LASTLY YOUR DIGITAL PRESENCE', highlight: 'DIGITAL' }
      };
      
      const config = titles[stepIndex];
      if (!config) return QUIZ[stepIndex]?.title || '';
      
      const index = config.text.indexOf(config.highlight);
      if (index !== -1) {
        const before = config.text.substring(0, index);
        const after = config.text.substring(index + config.highlight.length);
        return before + '<span style="color: #FF3503;">' + config.highlight + '</span>' + after;
      }
      return config.text;
    }

    // Overall (uses "Overall Marketing Score" from the doc)
    const OVERALL_MESSAGES = {
      r0_25: `You're at the beginning of your marketing journey, and that's okay. It's an exciting place to be. Focus on brand and proposition clarity and a fast, functional website first, then run one simple campaign to prove traction and build momentum.`,
      r26_50: `The ingredients are here; now's the time to bring them together. Align on brand positioning, plan integrated campaigns with clear goals and budgets, and set up always-on tracking so you can invest in the right places in the future.`,
      r51_75: `You're on the upward trajectory with meaningful, marketing-attributed wins. Now's the time to push for distinctiveness, partner more with like-minded brands and creators, and make sure your 'marketing machine' is connected and optimised for growth.`,
      r76_90: `Strong performance with clear room to scale. Well done. Make sure you protect budget for long-term brand building, and use advanced measurement and insight to guide bigger, bolder bets. Consider the next 3-5 years; how might your marketing need to flex and evolve to stay relevant and resonant`,
      r91_100: `You're performing at the highest level and a proven growth leader. Keep the flywheel turning with continuous innovation, deeper customer insight, distinctive partnerships, and a long-term roadmap that balances today's returns with tomorrow's opportunities. Consider the next 3-5 years; how might your marketing need to flex and evolve to stay relevant and resonant?`
    };

    // Per-pillar copy straight from the doc
    const PILLAR_MESSAGES = {
      brand: {
        r0_25: `You're at the foundations stage – and that's great news, because any gains here will unlock everything else. Start by launching a sharp brand positioning, value proposition and audience definition. Then look to develop a motivating vision, mission, promise, and tone-of-voice – culminating in a simple one-pager you can share across the business.`,
        r26_50: `The building blocks exist but you might not be using them to influence decisions, or they're not being consistently applied. Tighten your positioning, align teams on your brand principles, and introduce a few lightweight guidelines so every touchpoint looks, feels, and sounds the same. Consider creating a 'playbook' where you show your brand being put to work in different scenarios and applications.`,
        r51_75: `You have a clear brand that occasionally goes off-piste. Double down on audience insight, build-out your brand identity as gaps appear, and set a cadence to measure brand awareness and perception so progress becomes visible. Create a 'playbook' where you show your brand being put to work in different scenarios and applications.`,
        r76_90: `Strong brand foundations are working for you. Great work! Keep momentum by stress-testing differentiation against competitors and distinctiveness in category, while elevating brand tracking from 'reporting how we're doing' to 'how can be go further'. Create a comprehensive marketing 'playbook' where you show your brand being put to work in different scenarios and applications.`,
        r91_100: `Your brand is tight, distinctive, and lived across the business. Smashing work! Sustain your edge with continuous audience research, deep market-level tracking, and periodic refreshes to stay culturally relevant without losing hard-won equity. Consider the next 3-5 years; how might the brand need to flex and evolve to stay relevant and resonant?`
      },
      campaigns: {
        r0_25: `Exciting times, because you've got loads of upside here. Create a simple annual plan that balances long-term brand building (circa. 40% of your budget) with short-term performance (60%). Set 2–3 overall objectives, and run one focused pilot campaign to see how you do against them.`,
        r26_50: `Marketing activity is happening but lacks integration or learning loops. Define clear objectives, audiences, channels, and budgets per campaign, then add test-and-learn rituals so every campaign learns from the last.`,
        r51_75: `You're running decent campaigns with room to stand out more. Push for bolder, more distinctive creative, experiment on new channels with modest tests, and report beyond vanity metrics to connect effort and spend, to business impact and ROI.`,
        r76_90: `Your campaigns are effective and increasingly integrated. Scale what is performing well, codify learnings into playbooks and guidelines, and protect a portion of budget for emotive brand-building ideas that compound over time.`,
        r91_100: `You're operating like a top performer. Huge congrats. Keep raising the bar of your campaigns by investing in fame-driving creative, structured experimentation, advanced attribution to guide confident, future-proof decisions. Consider the next 3-5 years; how might your campaigns and comms need to flex and evolve to stay relevant and resonant?`
      },
      social: {
        r0_25: `A fresh start can move the needle fast. Pick channels you want to put effort behind, define roles and content pillars on those channels, post consistently and engage directly with early advocates to spark community energy.`,
        r26_50: `You're active but not yet strategic. Clarify goals and roles by channel, tailor content to native behaviours, and trial small creator partnerships to add credibility and reach.`,
        r51_75: `You've got solid presence with untapped community power. Integrate creator collaborations across campaigns, reward loyal followers, and look to directly attribute your social media engagement to business goals.`,
        r76_90: `Your social engine is humming. Systematise co-creation with your top creators, build lifecycle moments that surprise and delight your community, deeply measure contribution and share insights with wider teams to amplify impact.`,
        r91_100: `You're setting the pace in social, and your community is strong! Keep leadership by nurturing owned communities, co-developing not just content but products with creators, and start using social intelligence to inform bigger brand and business decisions. Consider the next 3-5 years; how might your social presence and partnerships need to flex and evolve to stay relevant and resonant?`
      },
      content: {
        r0_25: `Now's the time to focus on helpful, consistent content. Develop plans for a simple editorial cadence, with email marketing at the core. Produce one hero asset, atomise and repurpose sections across channels, and set one primary goal per asset to learn quickly.`,
        r26_50: `You publish, but content resonance and performance aren't clear. Start tightly mapping content to the customer journey, enable basic segmentation in eCRM, and review results more frequently to refine topics, messaging, formats, design and cadence.`,
        r51_75: `You're delivering value with room to personalize more. Expand repurposing, A/B test subject lines and CTAs, build in more relevant personalisation, and use performance metrics and customer feedback to double down on themes that drive engagement and conversion.`,
        r76_90: `Your content and eCRM are working and delivering growth. Top work. Now's the time to deepen personalisation, automate recurring programs, and create dashboards that clearly demonstrate how content and eCRM performance is impacting pipeline and revenue.`,
        r91_100: `You operate a high-performing content and eCRM machine. Keep the edge by introducing deeper, niche segmentation, scaling modular content operations, and experiment with new technologies to steal a march on the chasing pack. Consider the next 3-5 years; how might your content and CRM need to flex and evolve to stay relevant and resonant?`
      },
      digital: {
        r0_25: `Start to treat your website as a "growth hub", not just an online brochure. Ensure it reflects your brand, has clear content sections and journeys, uses built-in analytics and event tracking, and the basics (speed, accessibility, and mobile UX) are solid.`,
        r26_50: `Essentials are in place, but web experience is uneven in places. Prioritize improving pages that drive conversions, introduce regular UX reviews, add social media pixels, and implement more trust cues and CTAs to capture demand.`,
        r51_75: `You have a solid digital presence, ready for optimization. Layer in structured testing (headlines, body copy, layout, navigation), tighten analytics for events and funnels, and begin exploring Generative Engine Optimization (GEO) to be accurately represented in AI search.`,
        r76_90: `Your web experience is performing well. Scale CRO with a test backlog, deepen accessibility, and expand Generative Engine Optimization (GEO) with high-quality content snippets, citations, and FAQ content that LLMs can parse.`,
        r91_100: `You're operating a best-in-class digital presence. Keep leading by integrating first-party data for on-page personalization, evolve Generative Engine Optimization (GEO) as AI search behaviours mature, and endorse your website as the central driver of business growth. Consider the next 3-5 years; how might your digital platforms need to flex and evolve to stay relevant and resonant?`
      }
    };

      function getTier(score){
        if (score <= 25) return {key:'ready-for-action', label:'A team ready-for-action'};
        if (score <= 50) return {key:'emerging', label:'An emerging team'};
        if (score <= 75) return {key:'meaningful', label:'A meaningful team'};
        if (score <= 90) return {key:'high-performing', label:'An high-performing team'};
        return {key:'true-growth', label:'A true growth team'};
      }

      // Utilities
      const STORAGE_KEY = 'marketing_audit_quiz_v1';
      const SUBMISSION_KEY = 'marketing_audit_quiz_submission_v1';
      // DEV: Set to false to restore normal flow. Also can disable via ?dev=off
      // const DEV_FORCE_RESULTS = true;
      // Generate varied but reasonable demo answers to produce copy for styling
      // function generateDummyAnswers(){
      //   // Answers are 1..5 per question; shape to QUIZ
      //   const presets = [
      //     [5,4,4,4,5],   // brand ≈ 88%
      //     [3,4,3,4,3],   // campaigns ≈ 64%
      //     [2,3,3,2,3],   // social ≈ 52%
      //     [4,4,4,3,4],   // content ≈ 78%
      //     [5,5,4,4,5],   // digital ≈ 92%
      //   ];
      //   return QUIZ.map((p, idx) => {
      //     const preset = presets[idx] || Array(p.questions.length).fill(4);
      //     // Ensure correct length
      //     return preset.slice(0, p.questions.length).concat(Array(Math.max(0, p.questions.length - preset.length)).fill(4));
      //   });
      // }

      function debounce(fn, wait){
        let t; return function(...args){
          clearTimeout(t); t = setTimeout(() => fn.apply(this, args), wait);
        };
      }

      function trackEvent(name, payload = {}){
        // Send to GA4
        if (typeof gtag !== 'undefined') {
          gtag('event', name, {
            ...payload,
            event_category: 'Marketing Growth Audit',
            event_label: name,
            // Add page context
            page_location: window.location.href,
            page_path: window.location.pathname,
            page_title: document.title
          });
        }
        // Keep console log for debugging
        console.log('[GA4 Event]', name, payload);
      }

      function emailValid(v){
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(v||'').trim());
      }

      // Wait for Vue to load before initializing
      function initVueApp() {
        if (typeof Vue === 'undefined') {
          console.warn('Vue not loaded yet, retrying...');
          setTimeout(initVueApp, 100);
          return;
        }

        const { createApp, defineComponent, reactive, computed, ref, watch, onMounted, onUnmounted, nextTick } = Vue;

      const ProgressBar = defineComponent({
        name: 'ProgressBar',
        props: { current: {type: Number, required: true}, total: {type: Number, required: true} },
        setup(props){
          const pct = computed(() => Math.min(100, Math.round(((props.current + 1) / props.total) * 100)));
          const steps = computed(() => Array.from({ length: props.total }, (_, i) => i + 1));
          return { pct, steps };
        },
        template: `
          <div>
            <div class="mga__progress-meta">
              <span>{{ 'Step ' + Math.min(current + 1, total) + ' of ' + total }}</span>
              <span>{{ pct }}%</span>
            </div>
            <div class="mga__progress-dashes" role="progressbar" :aria-valuenow="pct" aria-valuemin="0" aria-valuemax="100" :aria-label="'Progress: ' + pct + '%'">
              <span v-for="step in steps" :key="step" class="mga__progress-dash" :class="{ 'completed': step <= current + 1, 'active': step === current + 1 && current + 1 <= total }"></span>
            </div>
          </div>
        `
      });

      const StepQuestions = defineComponent({
        name: 'StepQuestions',
        emits: ['update:modelValue'],
        props: {
          pillar: { type: Object, required: true },
          stepIndex: { type: Number, required: true },
          modelValue: { type: Array, required: true } // answers array for this pillar
        },
        setup(props, { emit }){
          const isQuestionEnabled = (qIdx) => {
            // First question is always enabled
            if (qIdx === 0) return true;
            // Question is enabled if all previous questions are answered
            for (let i = 0; i < qIdx; i++) {
              if (typeof props.modelValue[i] !== 'number') {
                return false;
              }
            }
            return true;
          };

          const onChange = (qIdx, value) => {
            // Only allow changes if question is enabled
            if (!isQuestionEnabled(qIdx)) return;
            const next = props.modelValue.slice();
            next[qIdx] = value;
            emit('update:modelValue', next);
            
            // Track question answer
            trackEvent('audit_question_answered', {
              pillar_key: props.pillar.key,
              pillar_title: props.pillar.title,
              question_index: qIdx + 1,
              question_text: props.pillar.questions[qIdx].substring(0, 100), // First 100 chars
              answer_value: value,
              step_index: props.stepIndex + 1
            });
          };
          return { onChange, isQuestionEnabled };
        },
        template: `
          <fieldset>
            <legend class="mga__sr-only">{{ pillar.title }} questions</legend>
            <div v-for="(q, qIdx) in pillar.questions" :key="qIdx" class="mga__question" :class="{ 'mga__question--disabled': !isQuestionEnabled(qIdx) }">
              <div>{{ q }}</div>
              <div class="mga__likert">
                <template v-for="n in 5">
                  <div :key="'wrapper-' + n" class="mga__likert-item">
                    <input :id="'q-' + stepIndex + '-' + qIdx + '-' + n" :key="'i-' + n" type="radio" :name="'q-' + stepIndex + '-' + qIdx" :value="n" :checked="modelValue[qIdx] === n" :disabled="!isQuestionEnabled(qIdx)" @change="onChange(qIdx, n)" />
                    <label :for="'q-' + stepIndex + '-' + qIdx + '-' + n" :class="{ 'mga__likert-label--disabled': !isQuestionEnabled(qIdx) }">{{ n }}</label>
                  </div>
                </template>
              </div>
              <div class="mga__likert-hints">
                <span>1 = STRONGLY DISAGREE</span>
                <span>5 = STRONGLY AGREE</span>
              </div>
            </div>
          </fieldset>
        `
      });

      const LeadForm = defineComponent({
        name: 'LeadForm',
        emits: ['submit'],
        setup(_, { emit }){
          const name = ref('');
          const email = ref('');
          const company = ref('');
          const consent = ref(false);
          const errors = ref({ name: '', email: '', company: '', consent: '' });
          const loading = ref(false);

          const validate = () => {
            errors.value = { name: '', email: '', company: '', consent: '' };
            let ok = true;
            if (!name.value.trim()) { errors.value.name = 'Please enter your name.'; ok = false; }
            if (!emailValid(email.value)) { errors.value.email = 'Please enter a valid email.'; ok = false; }
            if (!company.value.trim()) { errors.value.company = 'Please enter your company.'; ok = false; }
            if (!consent.value) { errors.value.consent = 'Please provide consent to proceed.'; ok = false; }
            return ok;
          };

          const onSubmit = async () => {
            if (!validate()) return;
            loading.value = true;
            const lead = { name: name.value.trim(), email: email.value.trim(), company: company.value.trim(), consent: consent.value };
            emit('submit', { lead, done: () => { loading.value = false; } });
          };

          return { name, email, company, consent, errors, loading, onSubmit };
        },
        template: `
          <div class="card">
            <h2>Almost there — tell us about you</h2>
            <div class="form-grid" @keydown.enter.prevent="onSubmit">
              <div class="field">
                <label for="lead-name">Name</label>
                <input id="lead-name" type="text" v-model="name" autocomplete="name" required />
                <span class="error" v-if="errors.name">{{ errors.name }}</span>
              </div>
              <div class="field">
                <label for="lead-email">Email</label>
                <input id="lead-email" type="email" v-model="email" autocomplete="email" required />
                <span class="error" v-if="errors.email">{{ errors.email }}</span>
              </div>
              <div class="field">
                <label for="lead-company">Company</label>
                <input id="lead-company" type="text" v-model="company" autocomplete="organization" required />
                <span class="error" v-if="errors.company">{{ errors.company }}</span>
              </div>
              <div class="field">
                <label>
                  <input type="checkbox" v-model="consent" /> I consent to my data being used to contact me about this audit, and to be added to our newsletter database.
                </label>
                <span class="error" v-if="errors.consent">{{ errors.consent }}</span>
                <span class="hint">We’ll never share your details. You can opt out anytime.</span>
              </div>
              <div class="actions">
                <button type="button" @click="onSubmit" :disabled="loading">{{ loading ? 'Submitting…' : 'Submit & view results' }}</button>
              </div>
            </div>
          </div>
        `
      });

      const ResultsView = defineComponent({
        name: 'ResultsView',
        props: { quiz: {type: Array, required: true}, answers: {type: Array, required: true}, lead: {type: Object, required: false} },
        emits: ['restart'],
        setup(props, { emit }){
          const pillarScores = computed(() => props.quiz.map((p, i) => {
            const vals = props.answers[i] || [];
            const nums = vals.filter(v => typeof v === 'number');
            const avg = nums.length ? nums.reduce((a,b)=>a+b,0)/nums.length : 0;
            return Math.round((avg/5) * 100);
          }));
          const overall = computed(() => pillarScores.value.length ? Math.round(pillarScores.value.reduce((a,b)=>a+b,0)/pillarScores.value.length) : 0);
          const tier = computed(() => getTier(overall.value));
          const overallBandKey = computed(() => bandKeyFor(overall.value));
          const overallMessage = computed(() => OVERALL_MESSAGES[overallBandKey.value]);

          const pillarResults = computed(() => {
            return props.quiz.map((pillar, i) => {
              const score = pillarScores.value[i] || 0;
              const bandKey = bandKeyFor(score);
              const message = PILLAR_MESSAGES[pillar.key][bandKey];
              return { key: pillar.key, title: pillar.title, score, bandKey, message };
            });
          });

          // Animated counters - initialize with 0 values
          const animatedOverall = ref(0);
          const overallAnimationComplete = ref(false);
          const animatedPillarScores = reactive(
            pillarResults.value.reduce((acc, pillar) => {
              acc[pillar.key] = 0;
              return acc;
            }, {})
          );
          // Track which bars have finished animating for label fade-in
          const barAnimationComplete = reactive(
            pillarResults.value.reduce((acc, pillar) => {
              acc[pillar.key] = false;
              return acc;
            }, {})
          );
          // Flag to prevent multiple simultaneous animations
          const isAnimating = ref(false);
          // Flag to track if overall score animation has been triggered
          const overallHasAnimated = ref(false);
          // Track which individual bars have animated
          const barHasAnimated = reactive(
            pillarResults.value.reduce((acc, pillar) => {
              acc[pillar.key] = false;
              return acc;
            }, {})
          );
          // Ref for the overall score section to observe
          const overallSectionRef = ref(null);
          // Refs for individual bars to observe
          const barRefs = {};
          pillarResults.value.forEach((pillar) => {
            barRefs[pillar.key] = null;
          });
          // Store observer instances for cleanup
          let overallObserver = null;
          let barObservers = [];

          const resetAnimationState = () => {
            animatedOverall.value = 0;
            overallAnimationComplete.value = false;
            overallHasAnimated.value = false;
            pillarResults.value.forEach((pillar) => {
              animatedPillarScores[pillar.key] = 0;
              barAnimationComplete[pillar.key] = false;
              barHasAnimated[pillar.key] = false;
            });
            isAnimating.value = false;
          };

          const animateValue = (start, end, duration, callback, onComplete) => {
            const startTime = performance.now();
            const animate = (currentTime) => {
              const elapsed = currentTime - startTime;
              const progress = Math.min(elapsed / duration, 1);
              // Easing function for smooth animation
              const easeOutCubic = 1 - Math.pow(1 - progress, 3);
              const current = Math.round(start + (end - start) * easeOutCubic);
              callback(current);
              if (progress < 1) {
                requestAnimationFrame(animate);
              } else {
                callback(end);
                if (onComplete) onComplete();
              }
            };
            requestAnimationFrame(animate);
          };

          // Animate overall score
          const startOverallAnimation = () => {
            if (overallHasAnimated.value) return;
            overallHasAnimated.value = true;
            
            // Reset overall state
            animatedOverall.value = 0;
            overallAnimationComplete.value = false;
            
            nextTick(() => {
              setTimeout(() => {
                animateValue(0, overall.value, 1500, (val) => {
                  animatedOverall.value = val;
                }, () => {
                  // Animation complete - fade in tier chip
                  overallAnimationComplete.value = true;
                });
              }, 100);
            });
          };

          // Animate individual bar
          const startBarAnimation = (pillarKey) => {
            if (barHasAnimated[pillarKey]) return;
            barHasAnimated[pillarKey] = true;
            
            const pillar = pillarResults.value.find(p => p.key === pillarKey);
            if (!pillar) return;
            
            // Reset bar state
            animatedPillarScores[pillarKey] = 0;
            barAnimationComplete[pillarKey] = false;
            
            nextTick(() => {
              setTimeout(() => {
                animateValue(0, pillar.score, 1200, (val) => {
                  animatedPillarScores[pillarKey] = val;
                }, () => {
                  // Animation complete - fade in label
                  barAnimationComplete[pillarKey] = true;
                });
              }, 100);
            });
          };

          onMounted(() => {
            if (!('IntersectionObserver' in window)) {
              // Fallback: start animations immediately if IntersectionObserver is not supported
              startOverallAnimation();
              pillarResults.value.forEach((pillar) => {
                startBarAnimation(pillar.key);
              });
              return;
            }

            nextTick(() => {
              // Set up observer for overall score section (trigger much earlier)
              if (overallSectionRef.value) {
                overallObserver = new IntersectionObserver((entries) => {
                  entries.forEach((entry) => {
                    if (entry.isIntersecting && !overallHasAnimated.value) {
                      startOverallAnimation();
                      // Disconnect after first trigger
                      if (overallObserver) {
                        overallObserver.disconnect();
                        overallObserver = null;
                      }
                    }
                  });
                }, {
                  threshold: 0.01, // Trigger when just 1% is visible
                  rootMargin: '200px 0px 0px 0px' // Trigger 200px before entering viewport
                });
                
                overallObserver.observe(overallSectionRef.value);
              }

              // Set up observers for each individual bar
              pillarResults.value.forEach((pillar) => {
                const barRef = barRefs[pillar.key];
                if (barRef) {
                  const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                      if (entry.isIntersecting && !barHasAnimated[pillar.key]) {
                        startBarAnimation(pillar.key);
                        // Disconnect after first trigger
                        observer.disconnect();
                        // Remove from array
                        const index = barObservers.indexOf(observer);
                        if (index > -1) {
                          barObservers.splice(index, 1);
                        }
                      }
                    });
                  }, {
                    threshold: 0.1, // Trigger when 10% of the bar is visible
                    rootMargin: '100px 0px 0px 0px' // Trigger 100px before entering viewport
                  });
                  
                  observer.observe(barRef);
                  barObservers.push(observer);
                }
              });
            });
          });

          onUnmounted(() => {
            // Cleanup observers on component unmount
            if (overallObserver) {
              overallObserver.disconnect();
              overallObserver = null;
            }
            barObservers.forEach(observer => {
              observer.disconnect();
            });
            barObservers = [];
          });

          // Watch for changes in scores to reset animation state (e.g., when navigating back to results)
          // Note: Animations will only trigger when sections enter viewport
          watch([() => overall.value, () => pillarScores.value], () => {
            // Reset animation state when scores change
            if (overall.value > 0 || pillarScores.value.some(s => s > 0)) {
              overallHasAnimated.value = false;
              pillarResults.value.forEach((pillar) => {
                barHasAnimated[pillar.key] = false;
              });
              
              // Re-setup observers if they were disconnected
              if ('IntersectionObserver' in window) {
                nextTick(() => {
                  // Re-setup overall observer
                  if (overallSectionRef.value && !overallObserver) {
                    overallObserver = new IntersectionObserver((entries) => {
                      entries.forEach((entry) => {
                        if (entry.isIntersecting && !overallHasAnimated.value) {
                          startOverallAnimation();
                          if (overallObserver) {
                            overallObserver.disconnect();
                            overallObserver = null;
                          }
                        }
                      });
                    }, {
                      threshold: 0.01,
                      rootMargin: '200px 0px 0px 0px'
                    });
                    overallObserver.observe(overallSectionRef.value);
                  }
                  
                  // Re-setup bar observers
                  pillarResults.value.forEach((pillar) => {
                    const barRef = barRefs[pillar.key];
                    if (barRef && !barHasAnimated[pillar.key]) {
                      const observer = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                          if (entry.isIntersecting && !barHasAnimated[pillar.key]) {
                            startBarAnimation(pillar.key);
                            observer.disconnect();
                            const index = barObservers.indexOf(observer);
                            if (index > -1) {
                              barObservers.splice(index, 1);
                            }
                          }
                        });
                      }, {
                        threshold: 0.1,
                        rootMargin: '100px 0px 0px 0px'
                      });
                      observer.observe(barRef);
                      barObservers.push(observer);
                    }
                  });
                });
              }
            }
          }, { deep: true });

          const restart = () => {
            trackEvent('audit_restarted', {
              previous_overall_score: props.answers ? (() => {
                const pillarScores = props.quiz.map((p, i) => {
                  const vals = (props.answers[i] || []);
                  const nums = vals.filter(v => typeof v === 'number');
                  const avg = nums.length ? nums.reduce((a,b)=>a+b,0)/nums.length : 0;
                  return Math.round((avg/5)*100);
                });
                return pillarScores.length ? Math.round(pillarScores.reduce((a,b)=>a+b,0)/pillarScores.length) : 0;
              })() : null
            });
            emit('restart');
          };

          const trackBookCall = () => {
            const overallScore = overall.value;
            const tierLabel = tier.value.label;
            trackEvent('audit_book_call_clicked', {
              overall_score: overallScore,
              tier_key: tier.value.key,
              tier_label: tierLabel,
              link_url: 'https://calendly.com/lottie-saintnicks/marketers-growth-audit-saintnicks-discussion',
              link_text: 'Book a call'
            });
          };

          return { pillarScores, overall, tier, overallMessage, pillarResults, restart, trackBookCall, animatedOverall, animatedPillarScores, barAnimationComplete, overallAnimationComplete, overallSectionRef, barRefs };
        },
        template: `
          <div class="pt-40px">
            <div class="row g-0 align-items-start">
              <header class="border-bottom mb-0 px-0" style="border-color:#FF3503!important;">
                <h2 class="mga__results-title heading fw-400 line-height-1 text-white text-uppercase pb-20px">Your marketing audit results</h2>
              </header>
              
              <main class="row g-0 align-items-start pb-40px">
                <!-- Overall Score Section: Score on left, Message on right -->
                <section class="col-12 pt-40px" ref="overallSectionRef">
                  <div class="row g-0 align-items-start">
                    <div class="col-12 col-md-auto mga__overall-score-section">
                      <div class="mga__overall-num heading fw-600 line-height-1" :aria-label="'Overall score ' + overall + ' out of 100'">{{ animatedOverall }}%</div>
                      <div class="mga__overall-meta">
                        <div class="text text-white line-height-1">Overall score</div>
                        <div class="text mga__tier-chip fw-400 line-height-1" :class="{ 'mga__tier-chip--visible': overallAnimationComplete }"><span>{{ tier.label }}</span></div>
                      </div>
                    </div>
                    <div class="col-12 col-md mga__overall-message-section pt-30px pt-md-0 align-self-end">
                      <p class="mga__text text p-0 mb-0 mga__message-text" :class="{ 'mga__message-visible': overallAnimationComplete }">{{ overallMessage }}</p>
                    </div>
                  </div>
                </section>

                <!-- Chart Section: Full Width -->
                <section class="col-12 pt-40px">
                  <div class="row g-2 g-md-3 mga__bars">
                    <div v-for="p in pillarResults" :key="p.key" class="col-12 col-md mga__bar" :data-pillar-key="p.key" :ref="el => { if (el && barRefs) barRefs[p.key] = el }">
                      <!-- Mobile: Horizontal bar layout -->
                      <div class="mga__bar-mobile">
                        <div class="mga__bar-track mga__bar-track--mobile" role="img" :aria-label="p.title + ' score ' + p.score + '%'">
                          <span class="mga__bar-fill mga__bar-fill--animated mga__bar-fill--mobile" :style="{ width: Math.max(0, Math.min(100, animatedPillarScores[p.key] || 0)) + '%' }">
                            <span class="mga__bar-pct mga__bar-pct--mobile heading fw-400 line-height-1">{{ animatedPillarScores[p.key] || 0 }}%</span>
                          </span>
                        </div>
                        <footer class="mga__bar-footer--mobile m-0 p-0">
                          <div class="mga__bar-label heading fw-400 line-height-1">{{ p.title.toUpperCase() }}</div>
                          <div class="mga__bar-underline pt-20px pb-0"></div>
                          <div class="mga__bar-desc text pt-10px align-self-top">{{ p.message }}</div>
                        </footer>
                      </div>
                      <!-- Desktop: Vertical bar layout -->
                      <div class="mga__bar-desktop">
                        <div class="mga__bar-track mga__bar-track--desktop" role="img" :aria-label="p.title + ' score ' + p.score + '%'">
                          <span class="mga__bar-fill mga__bar-fill--animated mga__bar-fill--desktop" :style="{ height: Math.max(0, Math.min(100, animatedPillarScores[p.key] || 0)) + '%' }">
                            <span class="mga__bar-pct mga__bar-pct--desktop heading fw-400 line-height-1">{{ animatedPillarScores[p.key] || 0 }}%</span>
                          </span>
                        </div>
                        <footer class="mga__bar-footer--desktop align-self-top m-0 p-0">
                          <div class="mga__bar-label heading fw-400 line-height-1">{{ p.title.toUpperCase() }}</div>
                          <div class="mga__bar-underline pt-20px pb-0"></div>
                          <div class="mga__bar-desc text pt-10px align-self-top">{{ p.message }}</div>
                        </footer>
                      </div>
                    </div>
                  </div>
                </section>

                <!-- CTAs Section: Full Width, Side by Side -->
                <section class="col-12 pt-40px">
                  <div class="mga__ctas-container d-flex flex-column flex-md-row gap-3">
                    <button type="button" class="button-with-arrow -white bg-black" @click="restart">
                      <div class="arrow -white"></div>
                      <p class="headline text-white">Restart audit</p>
                    </button>

                    <button type="button" class="button-with-arrow -orange bg-orange" @click="trackBookCall">
                      <div class="arrow -black"></div>
                      <a target="_blank" href="https://calendly.com/lottie-saintnicks/marketers-growth-audit-saintnicks-discussion" class="headline text-black">Book a call</a>
                    </button>
                  </div>
                </section>
              </main>
              
            </div>
          </div>
        `
      });

      const App = {
        name: 'App',
        components: { ProgressBar, StepQuestions, LeadForm, ResultsView },
        setup(){
          const state = reactive({
            view: 'welcome', // welcome | quiz | lead | results
            currentStep: 0, // 0..4
            answers: QUIZ.map(p => Array(p.questions.length).fill(null)),
            lead: null,
            submitted: null,
            resultsKey: 0, // Key to force ResultsView remount on restart
          });

          // Load from localStorage
          const load = () => {
            try {
              const raw = localStorage.getItem(STORAGE_KEY);
              if (raw) {
                const data = JSON.parse(raw);
                if (data && typeof data === 'object') {
                  state.view = data.view || 'welcome';
                  state.currentStep = Number.isInteger(data.currentStep) ? data.currentStep : 0;
                  if (Array.isArray(data.answers) && data.answers.length === QUIZ.length) {
                    // Ensure each answer array has the correct length
                    state.answers = data.answers.map((stepAnswers, idx) => {
                      if (Array.isArray(stepAnswers) && stepAnswers.length === QUIZ[idx].questions.length) {
                        return stepAnswers;
                      }
                      return Array(QUIZ[idx].questions.length).fill(null);
                    });
                  }
                }
              }
            } catch(e){ console.warn('Failed to load state', e); }
          };

          const save = debounce(() => {
            try { localStorage.setItem(STORAGE_KEY, JSON.stringify({ view: state.view, currentStep: state.currentStep, answers: state.answers })); } catch(e) {}
          }, 200);

          const clearAll = () => {
            try { localStorage.removeItem(STORAGE_KEY); } catch(e){}
            state.view = 'welcome';
            state.currentStep = 0;
            state.answers = QUIZ.map(p => Array(p.questions.length).fill(null));
            state.resultsKey += 1; // Increment to force ResultsView remount
            resetCf7Form();
            scrollToWelcomeTop();
          };

          const stepCompleted = computed(() => {
            const vals = state.answers[state.currentStep] || [];
            return vals.length === QUIZ[state.currentStep].questions.length && vals.every(v => typeof v === 'number');
          });

          const progressCurrent = computed(() => state.currentStep);
          const progressTotal = computed(() => QUIZ.length);
          
          const quizTitleFormatted = computed(() => {
            return getQuizTitle(state.currentStep);
          });

          const quizViewRef = ref(null);
          const welcomeViewRef = ref(null);
          const leadViewRef = ref(null);

          const scrollToQuizTop = () => {
            nextTick(() => {
              if (quizViewRef.value) {
                quizViewRef.value.scrollIntoView({ behavior: 'smooth', block: 'start' });
              } else {
                // Fallback: scroll to top of page
                window.scrollTo({ top: 0, behavior: 'smooth' });
              }
            });
          };

          const scrollToWelcomeTop = () => {
            nextTick(() => {
              if (welcomeViewRef.value) {
                welcomeViewRef.value.scrollIntoView({ behavior: 'smooth', block: 'start' });
              } else {
                // Fallback: scroll to top of page
                window.scrollTo({ top: 0, behavior: 'smooth' });
              }
            });
          };

          const scrollToLeadTop = () => {
            nextTick(() => {
              if (leadViewRef.value) {
                leadViewRef.value.scrollIntoView({ behavior: 'smooth', block: 'start' });
              } else {
                // Fallback: scroll to top of page
                window.scrollTo({ top: 0, behavior: 'smooth' });
              }
            });
          };

          const goStart = () => { 
            state.view = 'quiz'; 
            state.currentStep = 0; 
            trackEvent('audit_started', {
              event_category: 'Marketing Growth Audit',
              engagement_time_msec: 0
            });
            scrollToQuizTop();
          };
          const goNext = () => {
            if (state.currentStep < QUIZ.length - 1) {
              const currentPillar = QUIZ[state.currentStep];
              const nextStep = state.currentStep + 1;
              state.currentStep = nextStep;
              
              // Calculate completion for current pillar
              const currentAnswers = state.answers[state.currentStep - 1] || [];
              const completed = currentAnswers.filter(v => typeof v === 'number').length;
              const total = currentPillar.questions.length;
              
              trackEvent('audit_step_completed', {
                pillar_key: currentPillar.key,
                pillar_title: currentPillar.title,
                step_number: state.currentStep,
                questions_completed: completed,
                questions_total: total,
                completion_percentage: Math.round((completed / total) * 100)
              });
              
              // Scroll to top of quiz view
              scrollToQuizTop();
            } else {
              state.view = 'lead';
              trackEvent('audit_quiz_completed', {
                total_steps: QUIZ.length,
                // Calculate preliminary scores
                pillar_scores: QUIZ.map((p, i) => {
                  const vals = state.answers[i] || [];
                  const nums = vals.filter(v => typeof v === 'number');
                  const avg = nums.length ? nums.reduce((a,b)=>a+b,0)/nums.length : 0;
                  return { pillar: p.key, score: Math.round((avg/5)*100) };
                })
              });
              // Scroll to top of lead form view
              scrollToLeadTop();
            }
          };
          const goBack = () => {
            if (state.view === 'lead') { 
              state.view = 'quiz'; 
              trackEvent('audit_back_to_quiz', { from: 'lead_form' });
              scrollToQuizTop();
              return; 
            }
            if (state.currentStep === 0) { 
              state.view = 'welcome'; 
              trackEvent('audit_back_to_welcome');
              scrollToWelcomeTop();
              return;
            }
            if (state.currentStep > 0) { 
              const currentPillar = QUIZ[state.currentStep];
              state.currentStep -= 1;
              trackEvent('audit_step_back', { 
                from_step: state.currentStep + 1,
                to_step: state.currentStep,
                pillar_key: currentPillar?.key
              });
              scrollToQuizTop();
            }
          };

          const onLeadSubmit = async ({ lead, done }) => {
            trackEvent('audit_lead_form_submit_attempt', {
              has_name: !!lead.name,
              has_email: !!lead.email,
              has_company: !!lead.company,
              has_consent: lead.consent
            });
            
            const payload = { lead, answers: state.answers, scores: null };
            // Calculate scores for submission
            const pillarScores = QUIZ.map((p, i) => {
              const vals = state.answers[i] || [];
              const nums = vals.filter(v => typeof v === 'number');
              const avg = nums.length ? nums.reduce((a,b)=>a+b,0)/nums.length : 0;
              return Math.round((avg/5)*100);
            });
            const overall = pillarScores.length ? Math.round(pillarScores.reduce((a,b)=>a+b,0)/pillarScores.length) : 0;
            payload.scores = { pillarScores, overall };
            
            try {
              await Promise.race([
                fetch('/api/quiz', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }),
                new Promise((_, rej) => setTimeout(() => rej(new Error('timeout')), 450))
              ]);
            } catch(e) {
              // swallow in demo; proceed regardless after small delay
            } finally {
              setTimeout(() => {
                try { localStorage.setItem(SUBMISSION_KEY, JSON.stringify({ ts: Date.now(), lead, answers: state.answers, scores: payload.scores })); } catch(e){}
                state.lead = lead;
                state.submitted = { answers: state.answers, scores: payload.scores };
                state.view = 'results';
                
                // Track results view with detailed score breakdown
                const tier = getTier(overall);
                trackEvent('audit_results_viewed', {
                  overall_score: overall,
                  tier_key: tier.key,
                  tier_label: tier.label,
                  pillar_scores: pillarScores.map((score, i) => ({
                    pillar: QUIZ[i].key,
                    score: score
                  })),
                  // Track score distribution
                  score_band: bandKeyFor(overall),
                  has_lead_data: true
                });
                
                done();
              }, 600);
            }
          };

          const updateLeadFormVisibility = () => {
            const el = document.getElementById('lead-form-server');
            if (!el) return;
            el.style.display = state.view === 'lead' ? 'block' : 'none';
          };

          const deepLinkResultsIfAny = () => {
            const params = new URLSearchParams(location.search);
            if (params.get('results') === '1') {
              try {
                const raw = localStorage.getItem(SUBMISSION_KEY);
                if (raw) {
                  const data = JSON.parse(raw);
                  if (data && data.answers && data.scores) {
                    state.view = 'results';
                    state.answers = data.answers;
                    state.submitted = { answers: data.answers, scores: data.scores };
                    return true;
                  }
                }
              } catch(e) {}
            }
            return false;
          };

          // Handle hasText class for form inputs (matching newsletter form behavior)
          const handleInputText = () => {
            const inputs = document.querySelectorAll('#lead-form-slot .wpcf7-form-control');
            inputs.forEach(input => {
              if (input.dataset.hasTextHandler) return; // Already has handler
              input.dataset.hasTextHandler = 'true';
              
              const updateHasText = () => {
                if (input.value && input.value.trim() !== '') {
                  input.classList.add('hasText');
                } else {
                  input.classList.remove('hasText');
                }
              };
              input.addEventListener('input', updateHasText);
              input.addEventListener('blur', updateHasText);
              updateHasText(); // Check initial state
            });
          };

          const mountCf7IntoSlot = () => {
            if (state.view !== 'lead') return;
            
            const server = document.getElementById('lead-form-server');
            const slot = document.getElementById('lead-form-slot');
            if (!server || !slot) return;
            
            let formRoot = server.querySelector('.wpcf7') || slot.querySelector('.wpcf7');
            if (!formRoot) return;
            
            // Don't manipulate during submission
            if (formRoot.classList.contains('submitting') || formRoot.classList.contains('sent')) {
              return;
            }
            
            // Move form to slot if needed
            if (formRoot.parentElement !== slot) {
              slot.innerHTML = '';
              slot.appendChild(formRoot);
            }
            
            server.style.display = 'none';
            slot.style.display = 'block';
            
            // Inject results and set up handlers
            injectResultsIntoCf7();
            handleInputText();
            
            // Set up submit listener to inject values before submission
            const form = formRoot.querySelector('form');
            if (form && !form.dataset.submitListenerAdded) {
              form.dataset.submitListenerAdded = 'true';
              form.addEventListener('submit', () => {
                injectResultsIntoCf7();
              }, { capture: true });
            }
          };

          const computeResults = () => {
            const pillarScores = QUIZ.map((p, i) => {
              const vals = state.answers[i] || [];
              const nums = vals.filter(v => typeof v === 'number');
              const avg = nums.length ? nums.reduce((a,b)=>a+b,0)/nums.length : 0;
              return Math.round((avg/5)*100);
            });
            const overall = pillarScores.length ? Math.round(pillarScores.reduce((a,b)=>a+b,0)/pillarScores.length) : 0;
            const perPillar = QUIZ.map((pillar, i) => {
              const score = pillarScores[i] || 0;
              const bandKey = bandKeyFor(score);
              const message = PILLAR_MESSAGES[pillar.key][bandKey];
              return { key: pillar.key, title: pillar.title, score, message };
            });
            return { overall, perPillar };
          };

          const ensureHiddenInput = (form, name) => {
            let input = form.querySelector(`input[name="${name}"]`);
            if (!input) {
              input = document.createElement('input');
              input.type = 'hidden';
              input.name = name;
              form.appendChild(input);
            }
            return input;
          };

          const injectResultsIntoCf7 = () => {
            const root = document.querySelector('#lead-form-slot .wpcf7') || document.querySelector('#lead-form-server .wpcf7');
            if (!root) return;
            const form = root.querySelector('form');
            if (!form) return;
            const results = computeResults();

            // Overall
            ensureHiddenInput(form, 'overall_score').value = String(results.overall);
            const overallKey = bandKeyFor(results.overall);
            ensureHiddenInput(form, 'overall_message').value = OVERALL_MESSAGES[overallKey];

            // Tier label
            const tier = getTier(results.overall);
            ensureHiddenInput(form, 'tier_label').value = tier.label;

            // Per-pillar scores and messages
            results.perPillar.forEach(p => {
              ensureHiddenInput(form, `pillar_${p.key}_score`).value = String(p.score);
              ensureHiddenInput(form, `pillar_${p.key}_message`).value = p.message;
            });
          };

          onMounted(() => {
            // DEV: Force results view with dummy data
            // const params = new URLSearchParams(location.search);
            // if (DEV_FORCE_RESULTS && params.get('dev') !== 'off') {
            //   const dummyAnswers = generateDummyAnswers();
            //   const pillarScores = QUIZ.map((p, i) => {
            //     const vals = dummyAnswers[i] || [];
            //     const nums = vals.filter(v => typeof v === 'number');
            //     const avg = nums.length ? nums.reduce((a,b)=>a+b,0)/nums.length : 0;
            //     return Math.round((avg/5)*100);
            //   });
            //   const overall = pillarScores.length ? Math.round(pillarScores.reduce((a,b)=>a+b,0)/pillarScores.length) : 0;
            //   state.answers = dummyAnswers;
            //   state.submitted = { answers: dummyAnswers, scores: { pillarScores, overall } };
            //   state.view = 'results';
            // } else if (!deepLinkResultsIfAny()) {
            //   load();
            // }
            if (!deepLinkResultsIfAny()) {
              load();
            }
            // If view is already 'results' on mount (from localStorage or deep link), increment key to trigger animations
            if (state.view === 'results') {
              state.resultsKey += 1;
            }
            updateLeadFormVisibility();
            mountCf7IntoSlot();

            // Handle CF7 events
            document.addEventListener('wpcf7invalid', () => {
              if (state.view === 'lead') {
                mountCf7IntoSlot();
              }
            });
            
            document.addEventListener('wpcf7mailsent', () => {
              try {
                const pillarScores = QUIZ.map((p, i) => {
                  const vals = state.answers[i] || [];
                  const nums = vals.filter(v => typeof v === 'number');
                  const avg = nums.length ? nums.reduce((a,b)=>a+b,0)/nums.length : 0;
                  return Math.round((avg/5)*100);
                });
                const overall = pillarScores.length ? Math.round(pillarScores.reduce((a,b)=>a+b,0)/pillarScores.length) : 0;
                state.submitted = { answers: state.answers, scores: { pillarScores, overall } };
              } catch(e) {}
              
              // Newsletter opt-in
              try {
                const root = document.querySelector('#lead-form-slot .wpcf7') || document.querySelector('#lead-form-server .wpcf7');
                const form = root ? root.querySelector('form') : null;
                if (form) {
                  const emailInput = form.querySelector('input[type="email"], input[name*="email" i]');
                  const nameInput = form.querySelector('input[name*="name" i], input[autocomplete="name"]');
                  const email = emailInput ? (emailInput.value || '').trim() : '';
                  const name = nameInput ? (nameInput.value || '').trim() : '';
                  if (email) {
                    fetch('/api/newsletter', {
                      method: 'POST',
                      headers: { 'Content-Type': 'application/json' },
                      body: JSON.stringify({ email, name, source: 'marketing_audit', consent: true })
                    }).catch(() => {});
                  }
                }
              } catch(e) {}
              
              // Calculate scores for tracking
              const pillarScores = QUIZ.map((p, i) => {
                const vals = state.answers[i] || [];
                const nums = vals.filter(v => typeof v === 'number');
                const avg = nums.length ? nums.reduce((a,b)=>a+b,0)/nums.length : 0;
                return Math.round((avg/5)*100);
              });
              const overall = pillarScores.length ? Math.round(pillarScores.reduce((a,b)=>a+b,0)/pillarScores.length) : 0;
              const tier = getTier(overall);
              
              state.view = 'results';
              trackEvent('audit_results_viewed', {
                overall_score: overall,
                tier_key: tier.key,
                tier_label: tier.label,
                pillar_scores: pillarScores.map((score, i) => ({
                  pillar: QUIZ[i].key,
                  score: score
                })),
                score_band: bandKeyFor(overall),
                has_lead_data: true,
                submission_method: 'contact_form_7'
              });
              updateLeadFormVisibility();
            });

            // Simple observer for form mounting
            const server = document.getElementById('lead-form-server');
            if (server && 'MutationObserver' in window) {
              const observer = new MutationObserver(() => {
                if (state.view === 'lead') {
                  mountCf7IntoSlot();
                }
              });
              observer.observe(server, { childList: true });
            }
          });

          // Watch view changes and mount form when needed
          watch(() => state.view, (newView, oldView) => {
            updateLeadFormVisibility();
            if (newView === 'lead') {
              nextTick(() => {
                mountCf7IntoSlot();
              });
            }
            // Force ResultsView remount when navigating to results to trigger animations
            if (newView === 'results' && oldView !== 'results') {
              state.resultsKey += 1;
            }
          });

          watch(() => [state.view, state.currentStep, state.answers], save, { deep: true });

          const resetCf7Form = () => {
            const root = document.querySelector('#lead-form-slot .wpcf7') || document.querySelector('#lead-form-server .wpcf7');
            if (!root) return;
            const formEl = root.querySelector('form');
            if (formEl && typeof formEl.reset === 'function') {
              formEl.reset();
            }
            root.classList.remove('sent', 'failed', 'invalid', 'submitting');
            const resp = root.querySelector('.wpcf7-response-output');
            if (resp) { resp.textContent = ''; resp.style.display = 'none'; }
            root.querySelectorAll('.wpcf7-not-valid-tip').forEach(el => el.remove());
            root.querySelectorAll('.wpcf7-form-control').forEach(el => el.removeAttribute('aria-invalid'));
          };

          return { state, QUIZ, goStart, goNext, goBack, stepCompleted, progressCurrent, progressTotal, onLeadSubmit, clearAll, quizTitleFormatted, quizViewRef, welcomeViewRef, leadViewRef };
        },
        template: `
          <div class="mga container-xl pb-60px">
            <div v-show="state.view === 'welcome'" ref="welcomeViewRef">
              <div class="pb-30px">
                <ProgressBar :current="-1" :total="progressTotal" />
              </div>
              <header class="mga__header col-md-8 welcome-only">
                <h1 class="mga__title text-white heading fw-600 m-0 p-0">READY TO START YOUR AUDIT?</h1>
              </header>

              <div class="mga__card">
                <div class="mga__actions">
                  <button type="button" class="button-with-arrow -white bg-black" @click="goStart">
                    <div class="arrow -white"></div>
                    <p class="headline text-black">BEGIN AUDIT</p>
                  </button>
                </div>
              </div>
            </div>

            <div v-show="state.view === 'quiz'" class="mga__quiz-view" ref="quizViewRef">
              <ProgressBar :current="progressCurrent" :total="progressTotal" />
              <div class="mga__card mga__quiz-card px-0">
                <h2 class="mga__subtitle text-white heading fw-400 m-0 pb-40px" v-html="quizTitleFormatted"></h2>
                <p class="mga__sr-only">Answer all questions to continue.</p>
                <div class="mga__quiz-content">
                  <StepQuestions :key="state.currentStep" :pillar="QUIZ[state.currentStep]" :step-index="state.currentStep" v-model="state.answers[state.currentStep]" />
                </div>
                <div class="mga__controls">
                  <button type="button" class="button-with-arrow -white bg-black" @click="goBack">
                    <div class="arrow -white -left"></div>
                    <p class="headline text-white">Back</p>
                  </button>
                  <button type="button" class="button-with-arrow -white bg-black" :disabled="!stepCompleted" @click="goNext">
                    <div class="arrow -white"></div>
                    <p class="headline text-white">Next</p>
                  </button>
                </div>
              </div>
            </div>

            <div v-show="state.view === 'lead'" class="mga__lead-view" ref="leadViewRef">
              <ProgressBar :current="progressTotal" :total="progressTotal" />
              <div class="mga__card">
                <h2 class="mga__subtitle text-white heading fw-400 m-0 pb-40px">Almost there — tell us about you</h2>
              </div>
              <div id="lead-form-slot" class="mga__lead-form-slot mga__card"></div>
              <div class="mb-2"></div>
              <div class="mga__controls">
                <button type="button" class="button-with-arrow -white bg-black" @click="goBack">
                  <div class="arrow -white -left"></div>
                  <p class="headline text-white">Back</p>
                </button>
              </div>
            </div>

            <div v-show="state.view === 'results'">
              <ResultsView :key="state.resultsKey" :quiz="QUIZ" :answers="state.answers" :lead="state.lead" @restart="clearAll" />
            </div>

          </div>
        `
      };

      createApp(App).mount('#app');
      } // End of initVueApp function

      // Start initialization
      initVueApp();

</script>


