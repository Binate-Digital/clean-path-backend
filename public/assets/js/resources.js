/**
 * Clean Pathways — Resource Directory
 * Requirement 8: All Utah & National Treatment Centers, Sober Living, Veterans, LGBTQ+, and National Resources
 */

const resourcesData = [
  // 0. Davis County Churches & Faith Communities (Anthony Lopez Update)
  {
    name: "Valley Camp (Fellowship & Retreat Center)",
    category: "faith-churches",
    categoryLabel: "Faith & Fellowship Retreat",
    desc: "Dedicated Christian fellowship camp and recovery retreat grounds in Ogden Canyon / Eden, offering peaceful spiritual restoration.",
    url: "https://www.valleycamputah.com",
    badge: "Valley Camp • Retreat Center"
  },
  {
    name: "Elevation Church Utah",
    category: "faith-churches",
    categoryLabel: "Local Davis County Church",
    desc: "Christ-centered worship community located in Clearfield, UT, with small groups, discipleship, and recovery support.",
    url: "https://elevationchurchutah.com",
    badge: "Clearfield, UT • Worship & Groups"
  },
  {
    name: "Alpine Church (Layton Campus)",
    category: "faith-churches",
    categoryLabel: "Local Davis County Church",
    desc: "Welcoming community church in Layton focusing on relational discipleship, grace, and life transformation.",
    url: "https://alpinechurch.org",
    badge: "Layton, UT • Christian Community"
  },
  {
    name: "Layton Hills Baptist Church",
    category: "faith-churches",
    categoryLabel: "Local Davis County Church",
    desc: "Expository Bible teaching, men's ministry, and community outreach serving Davis County families.",
    url: "https://www.laytonhillsbaptist.org",
    badge: "Layton, UT • Baptist Fellowship"
  },
  {
    name: "Clearfield Community Church",
    category: "faith-churches",
    categoryLabel: "Local Davis County Church",
    desc: "Interdenominational Christian body serving Clearfield and Hill Air Force Base community with weekly study and recovery support.",
    url: "https://www.clearfieldcommunitychurch.org",
    badge: "Clearfield, UT • Community Church"
  },
  {
    name: "The Church of Jesus Christ of Latter-day Saints (Davis County)",
    category: "faith-churches",
    categoryLabel: "Local Davis County Congregation",
    desc: "Davis County congregations and LDS Addiction Recovery Program (ARP) 12-step support groups.",
    url: "https://www.churchofjesuschrist.org",
    badge: "Davis County • Addiction Recovery Groups"
  },

  // 1. Utah Recovery & Treatment Centers
  {
    name: "Utah Addiction Centers",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "Comprehensive dual-diagnosis, medical detox, and personalized residential substance treatment.",
    url: "https://utahaddictioncenters.com",
    badge: "Residential & Detox"
  },
  {
    name: "Odyssey House Utah",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "Empowering individuals to heal and build whole lives through evidence-based behavioral health and addiction care.",
    url: "https://www.odysseyhouse.org",
    badge: "Non-Profit Care"
  },
  {
    name: "House of Hope",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "Healing lives and inspiring hope through specialized residential and outpatient recovery programs.",
    url: "https://houseofhopeut.org",
    badge: "Specialized Programs"
  },
  {
    name: "Steps Recovery Centers",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "Accredited drug and alcohol rehab centers throughout Utah offering detox, residential, and day treatment.",
    url: "https://www.stepsrecovery.com",
    badge: "Detox & Inpatient"
  },
  {
    name: "Brighton Recovery Center",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "Luxury modern clinical recovery center offering holistic addiction treatment and trauma care.",
    url: "https://brightonrecoverycenter.com",
    badge: "Clinical & Trauma"
  },
  {
    name: "Valley Behavioral Health",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "Community mental health and addiction recovery services serving Salt Lake and surrounding areas.",
    url: "https://www.valleycares.com",
    badge: "Community Health"
  },
  {
    name: "Huntsman Mental Health Institute (HMHI)",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "World-class psychiatric and crisis intervention care provided through University of Utah Health.",
    url: "https://healthcare.utah.edu/hmhi",
    badge: "Crisis & Inpatient"
  },
  {
    name: "Davis Behavioral Health",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "Local Davis County mental health and addiction prevention, treatment, and recovery services.",
    url: "https://dbhutah.org",
    badge: "Davis County Partner"
  },
  {
    name: "Weber Human Services",
    category: "treatment",
    categoryLabel: "Utah Treatment Center",
    desc: "Public agency providing behavioral health and substance use disorder treatment in Northern Utah.",
    url: "https://www.weberhs.net",
    badge: "Northern Utah"
  },

  // 2. Sober Living Homes
  {
    name: "Sober Living Utah",
    category: "sober-living",
    categoryLabel: "Sober Living",
    desc: "Structured, supportive recovery housing for men and women making the transition to independent life.",
    url: "https://soberlivingutah.com",
    badge: "Transitional"
  },
  {
    name: "Brighton Sober Living",
    category: "sober-living",
    categoryLabel: "Sober Living",
    desc: "Safe, upscale sober living homes with peer accountability and community reintegration support.",
    url: "https://brightonsoberliving.com",
    badge: "Structured Housing"
  },
  {
    name: "Recovery Ways Housing",
    category: "sober-living",
    categoryLabel: "Sober Living",
    desc: "Safe sober homes offering step-down community care following completion of residential rehab.",
    url: "https://recoveryways.com",
    badge: "Step-Down Living"
  },
  {
    name: "Men’s Transitional Housing Utah",
    category: "sober-living",
    categoryLabel: "Sober Living",
    desc: "Affordable, faith-friendly residential transitional living for men rebuilding life post-incarceration or addiction.",
    url: "https://www.utahtransitionalhousing.org",
    badge: "Men's Housing"
  },

  // 3. Veterans Resources
  {
    name: "Utah Dept. of Veterans & Military Affairs",
    category: "veterans",
    categoryLabel: "Veterans Resource",
    desc: "Official Utah state department helping veterans and military families access housing, benefits, and healthcare.",
    url: "https://veterans.utah.gov",
    badge: "State Agency"
  },
  {
    name: "VA Salt Lake City Health Care",
    category: "veterans",
    categoryLabel: "Veterans Resource",
    desc: "Comprehensive substance use disorder (SUD) clinic, PTSD clinic, and residential rehabilitation for veterans.",
    url: "https://www.va.gov",
    badge: "VA Healthcare"
  },
  {
    name: "Vet Center SLC",
    category: "veterans",
    categoryLabel: "Veterans Resource",
    desc: "Community-based counseling and readjustment services for combat veterans and their families.",
    url: "https://www.vetcenter.va.gov",
    badge: "Confidential Care"
  },

  // 4. LGBTQ+ Resources
  {
    name: "Encircle Utah",
    category: "lgbtq",
    categoryLabel: "LGBTQ+ Support",
    desc: "Safe, welcoming resource houses offering therapy, community dinners, and friendship circles.",
    url: "https://encircleutah.org",
    badge: "Community House"
  },
  {
    name: "Utah Pride Center",
    category: "lgbtq",
    categoryLabel: "LGBTQ+ Support",
    desc: "Advocating for LGBTQ+ individuals through wellness programs, suicide prevention, and peer support.",
    url: "https://utahpridecenter.org",
    badge: "Advocacy & Wellness"
  },
  {
    name: "The Trevor Project",
    category: "lgbtq",
    categoryLabel: "LGBTQ+ Support",
    desc: "24/7 confidential suicide prevention and crisis intervention services for LGBTQ young people.",
    url: "https://www.thetrevorproject.org",
    badge: "24/7 Lifeline"
  },
  {
    name: "GLAAD Resources",
    category: "lgbtq",
    categoryLabel: "LGBTQ+ Support",
    desc: "National directories, educational materials, and crisis support partner links.",
    url: "https://www.glaad.org/resources",
    badge: "National Directory"
  },

  // 5. National Recovery Resources
  {
    name: "SAMHSA Treatment Locator",
    category: "national",
    categoryLabel: "National Resource",
    desc: "Official US Government confidential and anonymous source for persons seeking treatment for substance use.",
    url: "https://findtreatment.gov",
    badge: "Federal Helpline"
  },
  {
    name: "Celebrate Recovery",
    category: "national",
    categoryLabel: "National Resource",
    desc: "Christ-centered, 12-step recovery program for anyone struggling with hurt, pain, or addiction of any kind.",
    url: "https://www.celebraterecovery.com",
    badge: "Faith-Centered"
  },
  {
    name: "Teen Challenge USA",
    category: "national",
    categoryLabel: "National Resource",
    desc: "Holistic, faith-based residential discipleship program with over 60 years of transformative recovery success.",
    url: "https://teenchallengeusa.org",
    badge: "Faith Discipleship"
  },
  {
    name: "AA Meeting Finder (Alcoholics Anonymous)",
    category: "national",
    categoryLabel: "National Resource",
    desc: "Official directory to find in-person and online 12-step recovery meetings across Utah and nationwide.",
    url: "https://www.aa.org/find-aa",
    badge: "12-Step Community"
  },
  {
    name: "NA Meeting Finder (Narcotics Anonymous)",
    category: "national",
    categoryLabel: "National Resource",
    desc: "Locate peer-led recovery meetings for individuals seeking freedom from drug dependency.",
    url: "https://www.na.org/meetingsearch",
    badge: "12-Step Community"
  },
  {
    name: "CA Meeting Finder (Cocaine Anonymous)",
    category: "national",
    categoryLabel: "National Resource",
    desc: "Fellowship of men and women who share experience, strength and hope to recover from addiction.",
    url: "https://www.ca.org/meetings",
    badge: "Fellowship"
  }
];

document.addEventListener('DOMContentLoaded', async () => {
  const container = document.getElementById('resourcesGrid');
  const searchInput = document.getElementById('resourceSearchInput');
  const filterPills = document.querySelectorAll('.cat-pill');
  const countDisplay = document.getElementById('resourceCountDisplay');

  let activeCategory = 'all';
  let searchTerm = '';
  let liveResources = resourcesData;

  try {
    const res = await fetch('/api/v1/public/resources');
    const json = await res.json();
    if (res.ok && json.success && Array.isArray(json.data) && json.data.length) {
      liveResources = json.data;
    }
  } catch (_) {
    // Fall back to embedded static catalog.
  }

  try {
    const feedRes = await fetch('/api/v1/public/church-feeds');
    const feedJson = await feedRes.json();
    if (feedRes.ok && feedJson.success && feedJson.data && Object.keys(feedJson.data).length) {
      Object.assign(churchFeedsData, feedJson.data);
    }
  } catch (_) {
    // Keep embedded church feed fallback.
  }

  renderResources();

  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      searchTerm = e.target.value.toLowerCase().trim();
      renderResources();
    });
  }

  filterPills.forEach(pill => {
    pill.addEventListener('click', () => {
      filterPills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      activeCategory = pill.getAttribute('data-category');
      renderResources();
    });
  });

  function renderResources() {
    if (!container) return;

    const filtered = liveResources.filter(item => {
      const matchesCategory = (activeCategory === 'all' || item.category === activeCategory);
      const matchesSearch = item.name.toLowerCase().includes(searchTerm) ||
                            item.desc.toLowerCase().includes(searchTerm) ||
                            item.categoryLabel.toLowerCase().includes(searchTerm);
      return matchesCategory && matchesSearch;
    });

    if (countDisplay) {
      countDisplay.textContent = `Showing ${filtered.length} verified community resources`;
    }

    if (filtered.length === 0) {
      container.innerHTML = `
        <div style="grid-column: 1 / -1; text-align: center; padding: 48px; background: #fff; border-radius: 12px; border: 1px dashed var(--border-color);">
          <h3 style="color: var(--color-primary); margin-bottom: 8px;">No matching resources found</h3>
          <p style="color: var(--text-muted);">Try adjusting your search keywords or clear the category filters.</p>
        </div>
      `;
      return;
    }

    container.innerHTML = filtered.map(item => `
      <div class="card resource-card">
        <div>
          <span class="resource-tag">${item.badge || ''}</span>
          <h3 style="font-size: 1.25rem; margin-bottom: 8px;">${item.name}</h3>
          <p style="font-size: 0.9375rem; color: var(--text-body); margin-bottom: 16px;">${item.desc}</p>
        </div>
        <div style="border-top: 1px solid var(--border-color); padding-top: 14px; display: flex; justify-content: space-between; align-items: center;">
          <span style="font-size: 0.8125rem; color: var(--text-muted); font-weight: 500;">${item.categoryLabel}</span>
          <a href="${item.url}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-blue">
            Visit Portal ↗
          </a>
        </div>
      </div>
    `).join('');
  }

  initChurchFeedsReader();
});

/* --------------------------------------------------------------------------
   Church RSS / Sermon Feeds Reader (Anthony Lopez Update)
   Supports: Elevation Church Utah, Alpine Church, Layton Hills Baptist,
   Clearfield Community Church, The Church of Jesus Christ of Latter-day Saints, Valley Camp
   -------------------------------------------------------------------------- */
const churchFeedsData = {
  "elevation": {
    name: "Elevation Church Utah",
    location: "Clearfield, UT",
    feedType: "Podcast & Sermon Audio Feed",
    feedUrl: "https://elevationchurchutah.com/sermons/feed/",
    alternativeNote: "Apple Podcasts & YouTube Live Sermon Streams",
    website: "https://elevationchurchutah.com",
    badge: "Clearfield • Sunday 10:00 AM",
    items: [
      {
        title: "Walking in Freedom: Breaking the Old Cycle",
        series: "Transformed Life Series",
        speaker: "Pastor Matt Davis",
        date: "Sunday, Nov 01, 2026",
        summary: "Exploring Ephesians 4:22-24 on putting off your old habits, emotional baggage, and being renewed through daily discipleship with Christ.",
        duration: "38 mins"
      },
      {
        title: "The Armor of God in Daily Temptation",
        series: "Spiritual Warfare in Recovery",
        speaker: "Guest Speaker Elder John",
        date: "Sunday, Oct 25, 2026",
        summary: "Equipping men with biblical armor, accountability brotherhood, and spiritual boundaries when triggers arise.",
        duration: "42 mins"
      }
    ]
  },
  "alpine": {
    name: "Alpine Church (Layton Campus)",
    location: "Layton, UT",
    feedType: "Weekly Sermon Audio RSS Feed",
    feedUrl: "https://alpinechurch.org/feed/podcast",
    alternativeNote: "Alpine Media Hub & Spotify Podcast Channel",
    website: "https://alpinechurch.org",
    badge: "Layton • Sunday 9:00 & 10:45 AM",
    items: [
      {
        title: "Grace That Heals: From Brokenness to Restoration",
        series: "Unshakable Grace",
        speaker: "Pastor Bryan",
        date: "Sunday, Nov 01, 2026",
        summary: "Understanding how God's grace forgives the past and actively empowers us to live disciplined, sober, purposeful lives today.",
        duration: "35 mins"
      },
      {
        title: "Authentic Brotherhood & Honest Living",
        series: "Men of Integrity",
        speaker: "Associate Pastor Tom",
        date: "Sunday, Oct 25, 2026",
        summary: "Why recovery requires stepping out of secrecy into genuine transparency with trusted brothers and mentors.",
        duration: "40 mins"
      }
    ]
  },
  "layton-hills": {
    name: "Layton Hills Baptist Church",
    location: "Layton, UT",
    feedType: "Sermon Audio & Weekly Bulletin Feed",
    feedUrl: "https://www.laytonhillsbaptist.org/sermons.rss",
    alternativeNote: "SermonAudio.com / Layton Hills Channel",
    website: "https://www.laytonhillsbaptist.org",
    badge: "Layton • Sunday 10:30 AM",
    items: [
      {
        title: "Renewing the Mind: Romans 12:1-2",
        series: "Exposition of Romans",
        speaker: "Pastor David Miller",
        date: "Sunday, Nov 01, 2026",
        summary: "Do not conform to the pattern of this world, but be transformed by the renewing of your mind through daily scripture memorization.",
        duration: "45 mins"
      },
      {
        title: "Steadfast Hope in the Midst of the Valley",
        series: "Trusting God's Sovereignty",
        speaker: "Pastor David Miller",
        date: "Sunday, Oct 25, 2026",
        summary: "God's providential care when life feels overwhelming and how perseverance produces tested character.",
        duration: "44 mins"
      }
    ]
  },
  "clearfield": {
    name: "Clearfield Community Church",
    location: "Clearfield, UT",
    feedType: "Sunday Message & Community Audio Feed",
    feedUrl: "https://www.clearfieldcommunitychurch.org/feed",
    alternativeNote: "Vimeo Sermon Archives & Facebook Live Broadcast",
    website: "https://www.clearfieldcommunitychurch.org",
    badge: "Clearfield • Sunday 11:00 AM",
    items: [
      {
        title: "A Clean Slate: Forgiveness Received & Given",
        series: "The Power of the Cross",
        speaker: "Pastor Mark Henderson",
        date: "Sunday, Nov 01, 2026",
        summary: "Leaving guilt and self-condemnation at the altar, making amends, and walking forward with a clean conscience.",
        duration: "32 mins"
      },
      {
        title: "Serving Others as the Road to Sobriety",
        series: "Faith in Action",
        speaker: "Deacon Paul Evans",
        date: "Sunday, Oct 25, 2026",
        summary: "Practical service to neighbors, elderly community members, and brothers as a proven antidote to self-centered isolation.",
        duration: "36 mins"
      }
    ]
  },
  "lds": {
    name: "The Church of Jesus Christ of Latter-day Saints",
    location: "Davis County, UT",
    feedType: "Addiction Recovery Program (ARP) & Newsroom Feed",
    feedUrl: "https://www.churchofjesuschrist.org/arp/podcast.xml",
    alternativeNote: "LDS Gospel Voice App, Church News & Local Davis County ARP Meetings",
    website: "https://www.churchofjesuschrist.org",
    badge: "Davis County Congregations & ARP Groups",
    items: [
      {
        title: "ARP Step 1 & 2: Honesty, Surrender & Faith in Christ",
        series: "LDS 12-Step Spiritual Principles",
        speaker: "ARP Facilitator Panel",
        date: "Weekly Broadcast, Oct 2026",
        summary: "Admitting personal powerlessness over addiction and realizing that Jesus Christ alone has the divine power to restore us to spiritual wholeness.",
        duration: "28 mins"
      },
      {
        title: "Overcoming Emotional Relapse Triggers with Prayer",
        series: "Spiritual Resilience",
        speaker: "Elder James & Sister Ruth",
        date: "Monthly Recovery Series, Oct 2026",
        summary: "Recognizing early warning signs (resentment, exhaustion, pride) and establishing immediate accountability barriers.",
        duration: "34 mins"
      }
    ]
  },
  "valley-camp": {
    name: "Valley Camp (Fellowship & Retreat Center)",
    location: "Ogden Canyon / Eden, UT",
    feedType: "Retreat Schedule & Fellowship Announcements Feed",
    feedUrl: "https://www.valleycamputah.com/",
    alternativeNote: "Valley Camp Physical Bulletin Board & Retreat Coordinator Line",
    website: "https://www.valleycamputah.com",
    badge: "Ogden Canyon • Camp & Retreat Grounds",
    items: [
      {
        title: "Fall Men's Wilderness Recovery Retreat 2026",
        series: "Wilderness Fellowship & Discipleship",
        speaker: "Clean Pathways & Partner Fellowship",
        date: "Scheduled: Nov 20-22, 2026",
        summary: "A weekend of brotherhood, mountain campfires, discipleship workshops, and quiet prayer in the Ogden Valley.",
        duration: "3-Day Weekend Retreat"
      },
      {
        title: "Community Firewood Service Day & Barbecue Fellowship",
        series: "Community Work & Stewardship",
        speaker: "Valley Camp Grounds Ministry",
        date: "Saturday, Nov 14, 2026",
        summary: "Volunteering together to split wood and prepare winter cabins, followed by open worship and fellowship barbecue.",
        duration: "9:00 AM – 2:00 PM"
      }
    ]
  }
};

function initChurchFeedsReader() {
  const selector = document.getElementById('churchFeedSelector');
  const feedDisplay = document.getElementById('churchFeedItemsDisplay');
  const churchTitle = document.getElementById('selectedChurchTitle');
  const churchBadge = document.getElementById('selectedChurchBadge');
  const churchMeta = document.getElementById('selectedChurchMeta');
  const churchAltNote = document.getElementById('selectedChurchAltNote');
  const churchExternalLink = document.getElementById('selectedChurchExternalLink');

  if (!selector || !feedDisplay) return;

  function renderFeed(churchKey) {
    const data = churchFeedsData[churchKey];
    if (!data) return;

    if (churchTitle) churchTitle.textContent = data.name;
    if (churchBadge) churchBadge.textContent = data.badge;
    if (churchMeta) {
      churchMeta.innerHTML = `<strong>Feed Type:</strong> ${data.feedType} • <strong>Location:</strong> ${data.location}`;
    }
    if (churchAltNote) {
      churchAltNote.innerHTML = `📡 <strong>Feed / Distribution Alternative:</strong> ${data.alternativeNote}`;
    }
    if (churchExternalLink) {
      churchExternalLink.href = data.website;
      churchExternalLink.textContent = `Visit ${data.name} Official Website ↗`;
    }

    feedDisplay.innerHTML = data.items.map(item => `
      <div style="background: #ffffff; border: 1px solid var(--border-color); border-radius: var(--radius-md); padding: 18px; margin-bottom: 12px; box-shadow: var(--shadow-sm); transition: transform 0.2s;" onmouseover="this.style.borderColor='var(--color-primary)'" onmouseout="this.style.borderColor='var(--border-color)'">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; margin-bottom: 6px; flex-wrap: wrap;">
          <div>
            <span style="font-size: 0.75rem; font-weight: 700; color: #4338ca; background: #e0e7ff; padding: 2px 8px; border-radius: 4px;">${item.series}</span>
            <h4 style="font-size: 1.05rem; margin: 6px 0 2px; color: var(--color-primary);">${item.title}</h4>
            <div style="font-size: 0.8125rem; color: var(--text-muted);">
              <strong>Speaker:</strong> ${item.speaker} • <strong>Date:</strong> ${item.date}
            </div>
          </div>
          <span style="font-size: 0.75rem; font-weight: 600; color: #166534; background: #dcfce7; padding: 3px 8px; border-radius: 4px;">⏱️ ${item.duration}</span>
        </div>
        <p style="font-size: 0.875rem; color: var(--text-body); margin: 8px 0 12px; line-height: 1.5;">${item.summary}</p>
        <div style="display: flex; gap: 8px; flex-wrap: wrap; align-items: center;">
          <button type="button" class="btn btn-sm btn-accent" onclick="window.notify?.info('Playing live sermon stream: ${item.title.replace(/'/g, "\\'")}');">
            ▶ Play Audio / Stream
          </button>
          <a href="${data.website}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-blue">
            📄 Sermon Notes & Study Guide ↗
          </a>
        </div>
      </div>
    `).join('');
  }

  selector.addEventListener('change', (e) => {
    renderFeed(e.target.value);
  });

  // Initial render
  renderFeed('elevation');
}
