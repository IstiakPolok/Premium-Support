import React from 'react';
import {
  AbsoluteFill,
  Easing,
  interpolate,
  Sequence,
  spring,
  useCurrentFrame,
  useVideoConfig,
} from 'remotion';

const COLORS = {
  navy: '#0b1f36',
  slate: '#142840',
  red: '#c9151d',
  green: '#087d50',
  gold: '#c99a2e',
  ink: '#111827',
  muted: '#667085',
  line: '#d8dee8',
  panel: '#ffffff',
  page: '#f5f7fa',
};

const scenes = [
  {start: 0, duration: 360},
  {start: 360, duration: 570},
  {start: 930, duration: 660},
  {start: 1590, duration: 660},
  {start: 2250, duration: 690},
  {start: 2940, duration: 690},
  {start: 3630, duration: 540},
  {start: 4170, duration: 330},
] as const;

type ChatRow = {
  role: 'user' | 'app' | 'tool';
  label: string;
  text: string;
  accent?: string;
};

const toolNames = [
  'website_seo_page_analysis',
  'lead_inquiry_reading',
  'quotation_draft_generation',
  'hr_candidate_filtering',
  'operations_schedule_reading',
  'seo_task_planning',
  'backlink_outreach_planning',
];

const useSceneProgress = (sceneIndex: number) => {
  const frame = useCurrentFrame();
  const scene = scenes[sceneIndex];
  return Math.min(1, Math.max(0, (frame - scene.start) / scene.duration));
};

const FadeIn: React.FC<{
  children: React.ReactNode;
  delay?: number;
  y?: number;
  style?: React.CSSProperties;
}> = ({children, delay = 0, y = 26, style}) => {
  const frame = useCurrentFrame();
  const local = Math.max(0, frame - delay);
  const opacity = interpolate(local, [0, 24], [0, 1], {
    extrapolateLeft: 'clamp',
    extrapolateRight: 'clamp',
  });
  const translateY = interpolate(local, [0, 28], [y, 0], {
    extrapolateLeft: 'clamp',
    extrapolateRight: 'clamp',
    easing: Easing.out(Easing.cubic),
  });

  return (
    <div style={{opacity, transform: `translateY(${translateY}px)`, ...style}}>
      {children}
    </div>
  );
};

const BrandMark: React.FC<{compact?: boolean}> = ({compact = false}) => (
  <div style={{display: 'flex', alignItems: 'center', gap: compact ? 12 : 18}}>
    <div
      style={{
        width: compact ? 54 : 76,
        height: compact ? 54 : 76,
        borderRadius: 14,
        background: COLORS.panel,
        border: `2px solid ${COLORS.line}`,
        display: 'grid',
        placeItems: 'center',
        boxShadow: '0 14px 34px rgba(11,31,54,0.16)',
      }}
    >
      <div style={{fontWeight: 900, fontSize: compact ? 16 : 23, color: COLORS.red}}>
        PSFM
      </div>
    </div>
    <div>
      <div
        style={{
          fontSize: compact ? 22 : 32,
          fontWeight: 850,
          color: COLORS.navy,
          lineHeight: 1.05,
        }}
      >
        Premium Support Facility Management
      </div>
      <div style={{fontSize: compact ? 13 : 18, color: COLORS.muted, marginTop: 6}}>
        Saudi Arabia facility, manpower, maintenance, and contracting support
      </div>
    </div>
  </div>
);

const Header: React.FC<{section: string}> = ({section}) => (
  <div
    style={{
      height: 96,
      display: 'flex',
      alignItems: 'center',
      justifyContent: 'space-between',
      borderBottom: `1px solid ${COLORS.line}`,
      padding: '0 72px',
      background: 'rgba(255,255,255,0.95)',
    }}
  >
    <BrandMark compact />
    <div
      style={{
        display: 'flex',
        alignItems: 'center',
        gap: 12,
        fontSize: 19,
        color: COLORS.navy,
        fontWeight: 750,
      }}
    >
      <span
        style={{
          width: 12,
          height: 12,
          borderRadius: '50%',
          background: COLORS.green,
          boxShadow: `0 0 0 7px rgba(8,125,80,0.12)`,
        }}
      />
      {section}
    </div>
  </div>
);

const BrowserFrame: React.FC<{
  title: string;
  children: React.ReactNode;
  rightLabel?: string;
}> = ({title, children, rightLabel}) => (
  <div
    style={{
      borderRadius: 8,
      overflow: 'hidden',
      background: COLORS.panel,
      border: `1px solid ${COLORS.line}`,
      boxShadow: '0 24px 72px rgba(11,31,54,0.18)',
    }}
  >
    <div
      style={{
        height: 54,
        background: COLORS.navy,
        display: 'flex',
        alignItems: 'center',
        justifyContent: 'space-between',
        padding: '0 24px',
        color: '#fff',
      }}
    >
      <div style={{display: 'flex', gap: 9, alignItems: 'center'}}>
        <span style={{width: 13, height: 13, borderRadius: '50%', background: '#ff5f57'}} />
        <span style={{width: 13, height: 13, borderRadius: '50%', background: '#febc2e'}} />
        <span style={{width: 13, height: 13, borderRadius: '50%', background: '#28c840'}} />
        <span style={{fontSize: 18, marginLeft: 16, fontWeight: 700}}>{title}</span>
      </div>
      {rightLabel ? <div style={{fontSize: 15, opacity: 0.82}}>{rightLabel}</div> : null}
    </div>
    {children}
  </div>
);

const PromptCard: React.FC<{title: string; body: string; meta?: string}> = ({title, body, meta}) => (
  <div
    style={{
      background: '#f8fafc',
      border: `1px solid ${COLORS.line}`,
      borderRadius: 8,
      padding: 24,
      minHeight: 142,
    }}
  >
    <div style={{fontSize: 18, color: COLORS.muted, fontWeight: 750, marginBottom: 10}}>
      {title}
    </div>
    <div style={{fontSize: 25, color: COLORS.ink, lineHeight: 1.35, fontWeight: 650}}>
      {body}
    </div>
    {meta ? (
      <div style={{fontSize: 16, color: COLORS.green, fontWeight: 800, marginTop: 14}}>
        {meta}
      </div>
    ) : null}
  </div>
);

const ChatMock: React.FC<{rows: ChatRow[]}> = ({rows}) => {
  const frame = useCurrentFrame();
  return (
    <div style={{display: 'grid', gap: 18}}>
      {rows.map((row, index) => {
        const visible = interpolate(frame, [index * 18, index * 18 + 16], [0, 1], {
          extrapolateLeft: 'clamp',
          extrapolateRight: 'clamp',
        });
        const isUser = row.role === 'user';
        const isTool = row.role === 'tool';
        return (
          <div
            key={row.label}
            style={{
              opacity: visible,
              transform: `translateY(${(1 - visible) * 16}px)`,
              display: 'grid',
              gridTemplateColumns: '148px 1fr',
              gap: 16,
              alignItems: 'start',
            }}
          >
            <div
              style={{
                fontSize: 16,
                fontWeight: 850,
                color: isUser ? COLORS.red : isTool ? COLORS.green : COLORS.navy,
                paddingTop: 13,
              }}
            >
              {row.label}
            </div>
            <div
              style={{
                background: isUser ? '#fff5f5' : isTool ? '#effaf4' : '#f7f9fc',
                border: `1px solid ${row.accent ?? COLORS.line}`,
                borderRadius: 8,
                padding: '18px 20px',
                fontSize: 21,
                color: COLORS.ink,
                lineHeight: 1.42,
                fontWeight: 600,
              }}
            >
              {row.text}
            </div>
          </div>
        );
      })}
    </div>
  );
};

const ToolPill: React.FC<{name: string; index: number}> = ({name, index}) => {
  const frame = useCurrentFrame();
  const opacity = interpolate(frame, [index * 10, index * 10 + 20], [0, 1], {
    extrapolateLeft: 'clamp',
    extrapolateRight: 'clamp',
  });
  return (
    <div
      style={{
        opacity,
        border: `1px solid ${COLORS.line}`,
        background: '#fff',
        borderRadius: 8,
        padding: '16px 18px',
        fontSize: 19,
        color: COLORS.navy,
        fontWeight: 800,
        boxShadow: '0 10px 22px rgba(11,31,54,0.07)',
      }}
    >
      {name}
    </div>
  );
};

const SceneShell: React.FC<{section: string; children: React.ReactNode}> = ({section, children}) => (
  <AbsoluteFill style={{background: COLORS.page, fontFamily: 'Arial, Helvetica, sans-serif'}}>
    <Header section={section} />
    <div style={{padding: '48px 72px'}}>{children}</div>
  </AbsoluteFill>
);

const IntroScene: React.FC = () => {
  const frame = useCurrentFrame();
  const pulse = spring({frame, fps: 30, config: {damping: 18, stiffness: 80}});
  return (
    <AbsoluteFill
      style={{
        background: `linear-gradient(135deg, ${COLORS.navy} 0%, #102b49 48%, #f8fafc 48%, #ffffff 100%)`,
        fontFamily: 'Arial, Helvetica, sans-serif',
        padding: 72,
      }}
    >
      <FadeIn>
        <div style={{width: 860, color: '#fff'}}>
          <div style={{fontSize: 26, fontWeight: 800, opacity: 0.86, marginBottom: 24}}>
            ChatGPT Apps Review Demo
          </div>
          <div style={{fontSize: 92, lineHeight: 1, fontWeight: 900}}>PSFM GPT</div>
          <div style={{fontSize: 34, lineHeight: 1.25, marginTop: 24, color: '#e6eef8'}}>
            Facility service support for Saudi Arabia and GCC business operations.
          </div>
          <div
            style={{
              marginTop: 42,
              display: 'grid',
              gridTemplateColumns: 'repeat(3, 1fr)',
              gap: 16,
              width: 790,
            }}
          >
            {['Read-only tools', 'Business drafting', 'SEO and operations support'].map((item) => (
              <div
                key={item}
                style={{
                  border: '1px solid rgba(255,255,255,0.24)',
                  borderRadius: 8,
                  padding: 18,
                  fontSize: 18,
                  fontWeight: 800,
                  background: 'rgba(255,255,255,0.08)',
                }}
              >
                {item}
              </div>
            ))}
          </div>
        </div>
      </FadeIn>
      <div
        style={{
          position: 'absolute',
          right: 104,
          top: 218,
          width: 520,
          height: 520,
          borderRadius: 24,
          background: COLORS.panel,
          boxShadow: '0 32px 92px rgba(11,31,54,0.28)',
          display: 'grid',
          placeItems: 'center',
          transform: `scale(${0.94 + pulse * 0.06})`,
        }}
      >
        <div style={{textAlign: 'center'}}>
          <div style={{fontSize: 84, color: COLORS.red, fontWeight: 950, letterSpacing: 0}}>
            PSFM
          </div>
          <div style={{fontSize: 26, color: COLORS.navy, fontWeight: 850, marginTop: 18}}>
            Premium Support Facility Management
          </div>
          <div style={{fontSize: 20, color: COLORS.muted, marginTop: 12}}>Saudi Arabia</div>
        </div>
      </div>
      <div style={{position: 'absolute', right: 104, bottom: 76, fontSize: 22, color: COLORS.navy}}>
        Demo recording for ChatGPT Apps submission
      </div>
    </AbsoluteFill>
  );
};

const AppSetupScene: React.FC = () => (
  <SceneShell section="App setup and MCP connection">
    <div style={{display: 'grid', gridTemplateColumns: '1.1fr 0.9fr', gap: 42}}>
      <FadeIn>
        <BrowserFrame title="OpenAI Platform | ChatGPT Apps" rightLabel="PSFM GPT">
          <div style={{padding: 34}}>
            <div style={{fontSize: 34, fontWeight: 900, color: COLORS.navy}}>App Info</div>
            <div style={{display: 'grid', gap: 18, marginTop: 24}}>
              <PromptCard title="App Name" body="PSFM GPT" />
              <PromptCard title="Subtitle" body="Facility service support" />
              <PromptCard title="Category" body="Business" />
            </div>
          </div>
        </BrowserFrame>
      </FadeIn>
      <FadeIn delay={20}>
        <div style={{display: 'grid', gap: 22}}>
          <div
            style={{
              background: COLORS.panel,
              border: `1px solid ${COLORS.line}`,
              borderRadius: 8,
              padding: 30,
              boxShadow: '0 18px 44px rgba(11,31,54,0.12)',
            }}
          >
            <div style={{fontSize: 22, fontWeight: 850, color: COLORS.muted}}>MCP server</div>
            <div style={{fontSize: 34, fontWeight: 900, color: COLORS.navy, marginTop: 12}}>
              https://mcp.premium-sa.com/sse
            </div>
            <div style={{fontSize: 20, color: COLORS.muted, lineHeight: 1.42, marginTop: 18}}>
              The app connects through a bearer-protected MCP endpoint that exposes only approved
              PSFM business support tools.
            </div>
          </div>
          <div style={{display: 'grid', gridTemplateColumns: 'repeat(2, 1fr)', gap: 16}}>
            {['No server files', 'No database writes', 'No destructive admin actions', 'No public posting'].map(
              (item) => (
                <div
                  key={item}
                  style={{
                    background: '#eef7f2',
                    border: '1px solid #cdebd9',
                    borderRadius: 8,
                    padding: 22,
                    color: COLORS.green,
                    fontSize: 20,
                    fontWeight: 850,
                  }}
                >
                  {item}
                </div>
              ),
            )}
          </div>
        </div>
      </FadeIn>
    </div>
  </SceneShell>
);

const ToolsScene: React.FC = () => (
  <SceneShell section="Approved PSFM tool surface">
    <div style={{display: 'grid', gridTemplateColumns: '0.9fr 1.1fr', gap: 42, alignItems: 'start'}}>
      <FadeIn>
        <div
          style={{
            background: COLORS.panel,
            borderRadius: 8,
            border: `1px solid ${COLORS.line}`,
            padding: 36,
            boxShadow: '0 18px 44px rgba(11,31,54,0.12)',
          }}
        >
          <div style={{fontSize: 48, lineHeight: 1.08, fontWeight: 950, color: COLORS.navy}}>
            Seven approved tools for business planning and review
          </div>
          <div style={{fontSize: 23, lineHeight: 1.45, color: COLORS.muted, marginTop: 24}}>
            Each tool is configured as read-only, non-destructive, and closed-world. The demo
            shows safe business workflows without exposing private credentials or changing records.
          </div>
          <div
            style={{
              marginTop: 32,
              borderTop: `1px solid ${COLORS.line}`,
              paddingTop: 24,
              display: 'grid',
              gap: 12,
            }}
          >
            {[
              ['readOnlyHint', 'true'],
              ['openWorldHint', 'false'],
              ['destructiveHint', 'false'],
            ].map(([key, value]) => (
              <div key={key} style={{display: 'flex', justifyContent: 'space-between', fontSize: 22}}>
                <span style={{color: COLORS.muted, fontWeight: 750}}>{key}</span>
                <span style={{color: value === 'true' ? COLORS.green : COLORS.red, fontWeight: 900}}>
                  {value}
                </span>
              </div>
            ))}
          </div>
        </div>
      </FadeIn>
      <div style={{display: 'grid', gridTemplateColumns: 'repeat(2, 1fr)', gap: 14}}>
        {toolNames.map((name, index) => (
          <ToolPill key={name} name={name} index={index} />
        ))}
      </div>
    </div>
  </SceneShell>
);

const SeoScene: React.FC = () => (
  <SceneShell section="Use case 1: SEO page analysis">
    <BrowserFrame title="ChatGPT | PSFM GPT" rightLabel="Tool-backed workflow">
      <div style={{padding: 34, display: 'grid', gridTemplateColumns: '1fr 0.95fr', gap: 32}}>
        <ChatMock
          rows={[
            {
              role: 'user',
              label: 'User',
              text: 'Analyze the PSFM cleaning services page in English and recommend SEO and conversion improvements.',
              accent: '#ffd5d8',
            },
            {
              role: 'tool',
              label: 'Tool',
              text: 'website_seo_page_analysis reads approved PSFM metadata and page context.',
              accent: '#bce7cd',
            },
            {
              role: 'app',
              label: 'PSFM GPT',
              text: 'Returns practical recommendations for title, H1, service scope, internal links, FAQ content, and quotation CTAs.',
            },
          ]}
        />
        <div style={{display: 'grid', gap: 18}}>
          {[
            'Strengthen Saudi target city and service category wording',
            'Add procurement-focused FAQ content',
            'Improve quotation and WhatsApp CTA visibility',
            'Link to services, industries, locations, and contact pages',
          ].map((item, index) => (
            <FadeIn key={item} delay={index * 14}>
              <div
                style={{
                  borderRadius: 8,
                  background: '#f8fafc',
                  border: `1px solid ${COLORS.line}`,
                  padding: '22px 24px',
                  fontSize: 22,
                  color: COLORS.ink,
                  fontWeight: 750,
                  lineHeight: 1.32,
                }}
              >
                {item}
              </div>
            </FadeIn>
          ))}
        </div>
      </div>
    </BrowserFrame>
  </SceneShell>
);

const QuotationScene: React.FC = () => (
  <SceneShell section="Use case 2: Quotation draft generation">
    <BrowserFrame title="ChatGPT | PSFM GPT" rightLabel="Draft only, no record saved">
      <div style={{padding: 34, display: 'grid', gridTemplateColumns: '0.95fr 1.05fr', gap: 32}}>
        <ChatMock
          rows={[
            {
              role: 'user',
              label: 'User',
              text: 'Draft a quotation for ABC Contracting for 35 housekeeping and site support staff in Jeddah for a 12-month contract.',
              accent: '#ffd5d8',
            },
            {
              role: 'tool',
              label: 'Tool',
              text: 'quotation_draft_generation creates structured quotation text only.',
              accent: '#bce7cd',
            },
            {
              role: 'app',
              label: 'PSFM GPT',
              text: 'The output includes opening copy, service scope, mobilization controls, commercial terms, and PSFM partnership language.',
            },
          ]}
        />
        <div
          style={{
            border: `1px solid ${COLORS.line}`,
            borderRadius: 8,
            padding: 28,
            background: '#fff',
          }}
        >
          <div style={{fontSize: 21, color: COLORS.muted, fontWeight: 850}}>Quotation Draft</div>
          <div style={{fontSize: 34, fontWeight: 950, color: COLORS.navy, marginTop: 12}}>
            Housekeeping and Site Support Staff
          </div>
          <div style={{fontSize: 21, color: COLORS.ink, lineHeight: 1.48, marginTop: 22}}>
            Dear ABC Contracting, PSFM is pleased to submit this quotation draft for
            housekeeping and site support manpower in Jeddah. Final pricing will depend on working
            hours, categories, transportation, accommodation, compliance, and site requirements.
          </div>
          <div style={{display: 'grid', gridTemplateColumns: 'repeat(2, 1fr)', gap: 14, marginTop: 26}}>
            {['35 personnel', '12-month duration', 'Jeddah location', 'No CRM write'].map((item) => (
              <div
                key={item}
                style={{
                  background: '#f8fafc',
                  border: `1px solid ${COLORS.line}`,
                  borderRadius: 8,
                  padding: 17,
                  fontSize: 19,
                  fontWeight: 850,
                  color: COLORS.navy,
                }}
              >
                {item}
              </div>
            ))}
          </div>
        </div>
      </div>
    </BrowserFrame>
  </SceneShell>
);

const ReadOnlyScene: React.FC = () => (
  <SceneShell section="Use case 3: Read-only operations and HR review">
    <BrowserFrame title="ChatGPT | PSFM GPT" rightLabel="Private planning surface">
      <div style={{padding: 34, display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 32}}>
        <ChatMock
          rows={[
            {
              role: 'user',
              label: 'User',
              text: 'Show the latest PSFM inquiries and find candidates in Jeddah with HVAC or electrician skills.',
              accent: '#ffd5d8',
            },
            {
              role: 'tool',
              label: 'Tools',
              text: 'lead_inquiry_reading and hr_candidate_filtering retrieve matching summaries in read-only mode.',
              accent: '#bce7cd',
            },
            {
              role: 'app',
              label: 'PSFM GPT',
              text: 'The response helps teams prioritize follow-up and workforce planning without contacting anyone or changing records.',
            },
          ]}
        />
        <div style={{display: 'grid', gap: 18}}>
          {[
            ['Sales follow-up', 'Recent inquiries can be reviewed for quotation priority.'],
            ['HR screening', 'Candidate summaries can be filtered by city, skill, status, and experience.'],
            ['Operations demand', 'Service booking signals can be read for planning and mobilization review.'],
          ].map(([title, body], index) => (
            <FadeIn key={title} delay={index * 16}>
              <div
                style={{
                  background: '#fff',
                  border: `1px solid ${COLORS.line}`,
                  borderRadius: 8,
                  padding: 26,
                  boxShadow: '0 10px 26px rgba(11,31,54,0.06)',
                }}
              >
                <div style={{fontSize: 27, fontWeight: 950, color: COLORS.navy}}>{title}</div>
                <div style={{fontSize: 21, color: COLORS.muted, lineHeight: 1.4, marginTop: 10}}>
                  {body}
                </div>
              </div>
            </FadeIn>
          ))}
        </div>
      </div>
    </BrowserFrame>
  </SceneShell>
);

const SafetyScene: React.FC = () => (
  <SceneShell section="Safety and review boundaries">
    <div style={{display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 36}}>
      <FadeIn>
        <div
          style={{
            background: COLORS.panel,
            borderRadius: 8,
            border: `1px solid ${COLORS.line}`,
            padding: 42,
            minHeight: 720,
          }}
        >
          <div style={{fontSize: 48, fontWeight: 950, color: COLORS.navy}}>What PSFM GPT can do</div>
          <div style={{display: 'grid', gap: 18, marginTop: 34}}>
            {[
              'Analyze approved PSFM page SEO context',
              'Read recent inquiry summaries for planning',
              'Generate quotation draft text',
              'Filter candidate summaries',
              'Prepare SEO and backlink task plans',
            ].map((item) => (
              <div
                key={item}
                style={{
                  background: '#eef7f2',
                  border: '1px solid #cdebd9',
                  borderRadius: 8,
                  padding: 22,
                  color: COLORS.green,
                  fontSize: 23,
                  fontWeight: 850,
                }}
              >
                {item}
              </div>
            ))}
          </div>
        </div>
      </FadeIn>
      <FadeIn delay={18}>
        <div
          style={{
            background: COLORS.panel,
            borderRadius: 8,
            border: `1px solid ${COLORS.line}`,
            padding: 42,
            minHeight: 720,
          }}
        >
          <div style={{fontSize: 48, fontWeight: 950, color: COLORS.navy}}>What it cannot do</div>
          <div style={{display: 'grid', gap: 18, marginTop: 34}}>
            {[
              'No lead deletion or status changes',
              'No WhatsApp, email, or public posting',
              'No server files, shell access, or credentials',
              'No scheduling changes or hiring decisions',
              'No destructive admin actions',
            ].map((item) => (
              <div
                key={item}
                style={{
                  background: '#fff5f5',
                  border: '1px solid #ffd5d8',
                  borderRadius: 8,
                  padding: 22,
                  color: COLORS.red,
                  fontSize: 23,
                  fontWeight: 850,
                }}
              >
                {item}
              </div>
            ))}
          </div>
        </div>
      </FadeIn>
    </div>
  </SceneShell>
);

const SubmissionScene: React.FC = () => (
  <SceneShell section="Submission checklist">
    <div style={{display: 'grid', gridTemplateColumns: '1fr 0.9fr', gap: 42}}>
      <FadeIn>
        <BrowserFrame title="OpenAI Platform | Submit" rightLabel="Demo Recording URL">
          <div style={{padding: 40}}>
            <div style={{fontSize: 42, fontWeight: 950, color: COLORS.navy}}>Ready for review</div>
            <div style={{fontSize: 24, color: COLORS.muted, lineHeight: 1.45, marginTop: 18}}>
              Upload this MP4 to YouTube as an unlisted video. Paste the YouTube URL into the
              Demo Recording URL field before submitting PSFM GPT.
            </div>
            <div
              style={{
                marginTop: 34,
                border: `1px solid ${COLORS.line}`,
                borderRadius: 8,
                padding: 22,
                fontSize: 24,
                color: COLORS.navy,
                fontWeight: 850,
                background: '#f8fafc',
              }}
            >
              https://youtu.be/your-unlisted-demo-video
            </div>
          </div>
        </BrowserFrame>
      </FadeIn>
      <FadeIn delay={20}>
        <div style={{display: 'grid', gap: 18}}>
          {[
            'App info matches PSFM GPT',
            'MCP endpoint shown clearly',
            'Seven approved tools explained',
            'Three review workflows demonstrated',
            'Read-only safety boundaries stated',
          ].map((item, index) => (
            <div
              key={item}
              style={{
                background: '#fff',
                border: `1px solid ${COLORS.line}`,
                borderRadius: 8,
                padding: 24,
                fontSize: 24,
                fontWeight: 850,
                color: index === 4 ? COLORS.green : COLORS.navy,
                boxShadow: '0 12px 28px rgba(11,31,54,0.06)',
              }}
            >
              {item}
            </div>
          ))}
        </div>
      </FadeIn>
    </div>
  </SceneShell>
);

const ClosingScene: React.FC = () => {
  const progress = useSceneProgress(7);
  return (
    <AbsoluteFill
      style={{
        background: COLORS.navy,
        color: '#fff',
        fontFamily: 'Arial, Helvetica, sans-serif',
        display: 'grid',
        placeItems: 'center',
        padding: 80,
      }}
    >
      <div style={{textAlign: 'center', opacity: interpolate(progress, [0, 0.2], [0, 1])}}>
        <div style={{fontSize: 28, fontWeight: 850, color: '#dce7f3'}}>PSFM GPT</div>
        <div style={{fontSize: 74, lineHeight: 1.04, fontWeight: 950, marginTop: 24}}>
          Business-ready facility support inside ChatGPT
        </div>
        <div style={{fontSize: 30, color: '#dce7f3', marginTop: 28, lineHeight: 1.35}}>
          Built for professionalism, safety, quality, reliability, and long-term partnerships.
        </div>
        <div
          style={{
            margin: '54px auto 0',
            width: 640,
            borderTop: '1px solid rgba(255,255,255,0.26)',
            paddingTop: 32,
            fontSize: 24,
            fontWeight: 850,
            color: '#fff',
          }}
        >
          Upload this video to YouTube as unlisted, then paste the URL into OpenAI Platform.
        </div>
      </div>
    </AbsoluteFill>
  );
};

export const PSFMGPTDemo: React.FC = () => (
  <AbsoluteFill style={{background: COLORS.page}}>
    <Sequence from={scenes[0].start} durationInFrames={scenes[0].duration}>
      <IntroScene />
    </Sequence>
    <Sequence from={scenes[1].start} durationInFrames={scenes[1].duration}>
      <AppSetupScene />
    </Sequence>
    <Sequence from={scenes[2].start} durationInFrames={scenes[2].duration}>
      <ToolsScene />
    </Sequence>
    <Sequence from={scenes[3].start} durationInFrames={scenes[3].duration}>
      <SeoScene />
    </Sequence>
    <Sequence from={scenes[4].start} durationInFrames={scenes[4].duration}>
      <QuotationScene />
    </Sequence>
    <Sequence from={scenes[5].start} durationInFrames={scenes[5].duration}>
      <ReadOnlyScene />
    </Sequence>
    <Sequence from={scenes[6].start} durationInFrames={scenes[6].duration}>
      <SafetyScene />
    </Sequence>
    <Sequence from={scenes[7].start} durationInFrames={scenes[7].duration}>
      <SubmissionScene />
    </Sequence>
    <Sequence from={scenes[7].start + scenes[7].duration - 90} durationInFrames={90}>
      <ClosingScene />
    </Sequence>
  </AbsoluteFill>
);
