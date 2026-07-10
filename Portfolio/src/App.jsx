import { useState, useEffect, useRef } from 'react';
import './index.css';
import photo from "./photo.jpg";


// ── Reveal hook ──────────────────────────────────────────────────
function useReveal() {
  const ref = useRef(null);
  useEffect(() => {
    const el = ref.current;
    if (!el) return;
    const obs = new IntersectionObserver(([e]) => {
      if (e.isIntersecting) { el.classList.add('vis'); obs.disconnect(); }
    }, { threshold: 0.1 });
    obs.observe(el);
    return () => obs.disconnect();
  }, []);
  return ref;
}

function Reveal({ children, style }) {
  const ref = useReveal();
  return <div ref={ref} className="reveal" style={style}>{children}</div>;
}

// ── Data ─────────────────────────────────────────────────────────
const PROJECTS = [
  {
    icon: '🎫',
    title: 'Ticket Booking App',
    desc: 'A full-featured React Native mobile app built with Expo Go and Firebase. Delivers a seamless ticket purchasing experience with real-time backend integration and cross-platform support.',
    tech: ['React Native', 'TypeScript', 'Expo Go', 'Firebase'],
    url: 'https://github.com/MasudRanaMushfiq/Ticket-Booking-App',
  },
  {
    icon: '🧩',
    title: 'Chrome Extension',
    desc: 'A hands-on guide and working implementation of a Chrome Extension from scratch. Demonstrates browser API integration, manifest configuration, and content scripting for real-world automation.',
    tech: ['JavaScript', 'Chrome API', 'HTML', 'CSS'],
    url: 'https://github.com/MasudRanaMushfiq/Create-First-Chrome-Extension',
  },
  {
    icon: '⚙️',
    title: 'Data Structures & Algorithms',
    desc: 'A curated collection of DSA implementations in C++ covering core data structures, sorting algorithms, graph traversal, and dynamic programming patterns from second-year coursework.',
    tech: ['C++', 'Algorithms', 'Problem Solving'],
    url: 'https://github.com/MasudRanaMushfiq/DSA',
  },
  {
    icon: '☕',
    title: 'Java Project',
    desc: 'Object-oriented Java application demonstrating core OOP principles — encapsulation, inheritance, polymorphism, and abstraction — through a structured, real-world inspired project architecture.',
    tech: ['Java', 'OOP', 'Design Patterns'],
    url: 'https://github.com/MasudRanaMushfiq/Java_Project',
  },
  {
    icon: '📄',
    title: 'LaTeX for Technical Writing',
    desc: 'Professional document preparation using LaTeX for academic and technical writing. Covers mathematical typesetting, bibliography management, and structured document layouts for examinations.',
    tech: ['LaTeX', 'TeX', 'Technical Writing'],
    url: 'https://github.com/MasudRanaMushfiq/Latex-for-TWP',
  },
  {
    icon: '📚',
    title: 'CSE Academic Resources',
    desc: 'Comprehensive collection of code, notes, and projects from third semester CSE coursework. A valuable reference for algorithms, system design fundamentals, and academic work.',
    tech: ['C++', 'Algorithms', 'Systems'],
    url: 'https://github.com/MasudRanaMushfiq/CSE-Second-Year-First-Semester',
  },
];

const SKILLS = [
  { cat: 'Languages',        tags: ['C', 'C++', 'Java', 'JavaScript', 'TypeScript', 'Python'] },
  { cat: 'Frontend & Mobile', tags: ['HTML5', 'CSS3', 'React Native', 'Expo', 'Chrome Extensions'] },
  { cat: 'Data & AI',         tags: ['Pandas', 'NumPy', 'Machine Learning', 'Deep Learning', 'DSA'] },
  { cat: 'Tools & Systems',   tags: ['Git', 'GitHub', 'Firebase', 'LaTeX', 'OOP'] },
];

// ── Theme Toggle ─────────────────────────────────────────────────
function ThemeToggle({ dark, onToggle }) {
  return (
    <button
      className="theme-btn"
      onClick={onToggle}
      title={dark ? 'Switch to light mode' : 'Switch to dark mode'}
      aria-label="Toggle theme"
    >
      <div className="theme-btn-knob" />
    </button>
  );
}

// ── Navbar ───────────────────────────────────────────────────────
function Nav({ dark, onToggle }) {
  return (
    <nav>
      <a href="#top" className="nav-logo">MRM.</a>
      <div className="nav-right">
        <ul className="nav-links">
          {['about', 'skills', 'projects', 'education', 'contact'].map(s => (
            <li key={s}><a href={`#${s}`}>{s}</a></li>
          ))}
        </ul>
        <ThemeToggle dark={dark} onToggle={onToggle} />
      </div>
    </nav>
  );
}

// ── Hero ─────────────────────────────────────────────────────────
function Hero() {
  return (
    <div id="top" style={{ borderBottom: '1px solid var(--border)' }}>
      <div className="hero">
        <div>
          <div className="hero-eyebrow">Available for opportunities</div>
          <h1 className="hero-name">
            Masud<br />Rana <em>Mushfiq</em>
          </h1>
          <p className="hero-tagline">
            Computer Science undergrad at the University of Rajshahi, building elegant solutions
            at the intersection of <strong>web development</strong>,{' '}
            <strong>machine learning</strong>, and <strong>software engineering</strong>.
          </p>
          <div className="hero-ctas">
            <a href="#projects" className="btn-primary">View Projects →</a>
            <a
              href="https://github.com/MasudRanaMushfiq"
              target="_blank"
              rel="noopener noreferrer"
              className="btn-outline"
            >
              GitHub Profile
            </a>
          </div>
        </div>

        <div className="hero-visual">
          <div className="avatar-ring">
            <div className="avatar-inner">
              <img src={photo} />
            </div>
          </div>
          <div className="float-badge badge-1">
            <span className="badge-dot" />
            <span>Open to internships</span>
          </div>
          <div className="float-badge badge-2">
            <span>📍 Rajshahi, Bangladesh</span>
          </div>
        </div>
      </div>
    </div>
  );
}

// ── About ────────────────────────────────────────────────────────
function About() {
  return (
    <section id="about" className="section">
      <div className="section-label">01 — Who I am</div>
      <h2 className="section-title">Passionate builder,<br />curious learner</h2>
      <div className="about-grid">
        <Reveal>
          <div className="about-text">
            <p>
              I'm <strong>Masud Rana Mushfiq</strong>, a Computer Science undergraduate at the{' '}
              <strong>University of Rajshahi</strong>, Bangladesh. I'm driven by a deep curiosity
              about how technology can solve real-world problems — from crafting responsive frontend
              interfaces to exploring the mathematical foundations of artificial intelligence.
            </p>
            <p>
              My journey started with the fundamentals — C, C++, and data structures — and has
              grown into a passion for <strong>full-stack web development</strong>,{' '}
              <strong>mobile applications</strong>, and <strong>machine learning</strong>. I enjoy
              turning complex ideas into working, polished software.
            </p>
            <p>
              Beyond coding, I love discussing frontend architecture, object-oriented design
              patterns, and the latest in deep learning research. I believe the best engineers
              never stop asking "why?" and "how can this be better?"
            </p>
            <div style={{ marginTop: '2rem' }}>
              <a href="mailto:masudranaorg71@gmail.com" className="btn-outline">
                Get in touch →
              </a>
            </div>
          </div>
        </Reveal>

        <Reveal>
          <div className="stat-grid">
            {[
              ['35+', 'GitHub repositories'],
              ['6+',  'Technologies mastered'],
              ['🎯',  'Currently focused & building'],
            ].map(([num, label]) => (
              <div key={label} className="stat-item">
                <div className="stat-number">{num}</div>
                <div className="stat-label">{label}</div>
              </div>
            ))}
          </div>
        </Reveal>
      </div>
    </section>
  );
}

// ── Skills ───────────────────────────────────────────────────────
function Skills() {
  return (
    <div className="skills-wrapper" id="skills">
      <div className="skills-inner">
        <div className="section-label">02 — What I know</div>
        <h2 className="section-title">Technology stack</h2>
        <Reveal>
          <div className="skills-grid">
            {SKILLS.map(({ cat, tags }) => (
              <div key={cat} className="skill-cat">
                <div className="skill-cat-title">{cat}</div>
                <div className="skill-tags">
                  {tags.map(t => <span key={t} className="skill-tag">{t}</span>)}
                </div>
              </div>
            ))}
          </div>
        </Reveal>
      </div>
    </div>
  );
}

// ── Projects ─────────────────────────────────────────────────────
function Projects() {
  return (
    <section id="projects" className="section">
      <div className="section-label">03 — What I've built</div>
      <h2 className="section-title">Selected projects</h2>
      <div className="projects-grid">
        {PROJECTS.map(({ icon, title, desc, tech, url }) => (
          <Reveal key={title}>
            <div className="proj-card">
              <div className="proj-header">
                <div className="proj-icon">{icon}</div>
                <a href={url} target="_blank" rel="noopener noreferrer" className="proj-gh-link" title="View on GitHub">
                  ⇗
                </a>
              </div>
              <div className="proj-title">{title}</div>
              <div className="proj-desc">{desc}</div>
              <div className="proj-tech">
                {tech.map(t => <span key={t} className="tech-pill">{t}</span>)}
              </div>
            </div>
          </Reveal>
        ))}
      </div>
      <div style={{ textAlign: 'center', marginTop: '2.5rem' }}>
        <a
          href="https://github.com/MasudRanaMushfiq?tab=repositories"
          target="_blank"
          rel="noopener noreferrer"
          className="btn-outline"
        >
          View all 35+ repositories →
        </a>
      </div>
    </section>
  );
}

// ── Education ─────────────────────────────────────────────────────
function Education() {
  const ref = useReveal();
  return (
    <section id="education" className="section" style={{ paddingTop: '2rem' }}>
      <div className="section-label">04 — Where I study</div>
      <h2 className="section-title">Education</h2>
      <div ref={ref} className="reveal edu-card">
        <div className="edu-year">2022 – Present</div>
        <div>
          <div className="edu-degree">B.Sc. in Computer Science & Engineering</div>
          <div className="edu-inst">University of Rajshahi, Bangladesh</div>
          <div className="edu-desc">
            Pursuing a rigorous curriculum covering data structures, algorithms, OOP, web
            technologies, database systems, and foundations of AI and machine learning. Actively
            applying coursework to real projects and open-source contributions on GitHub.
          </div>
          <div className="edu-pills">
            {['Data Structures', 'Algorithms', 'OOP', 'Web Dev', 'AI & ML', 'Database Systems'].map(t => (
              <span key={t} className="tech-pill">{t}</span>
            ))}
          </div>
        </div>
      </div>
    </section>
  );
}

// ── Contact ───────────────────────────────────────────────────────
function Contact() {
  const LINKS = [
    { href: 'mailto:masudranaorg71@gmail.com', label: 'Email Me',  icon: '✉' },
    { href: 'https://github.com/MasudRanaMushfiq',                  label: 'GitHub',   icon: '⌥' },
    { href: 'https://linkedin.com/in/masud-rana-mushfiq',           label: 'LinkedIn', icon: 'in' },
    { href: 'https://facebook.com/MasudRanaMushfiq',                label: 'Facebook', icon: 'f' },
  ];

  return (
    <div id="contact" className="contact-wrapper">
      <div className="contact-inner">
        <div className="section-label" style={{ display: 'inline-block', marginBottom: '0.6rem' }}>
          05 — Let's connect
        </div>
        <Reveal>
          <h2 className="section-title" style={{ marginBottom: '1rem' }}>
            Let's build something{' '}
            <em style={{ fontStyle: 'italic', color: 'var(--accent)' }}>great together</em>
          </h2>
        </Reveal>
        <Reveal>
          <p className="contact-desc">
            Whether you have an opportunity, a project idea, or just want to chat about
            technology — I'm always happy to connect.
          </p>
        </Reveal>
        <Reveal>
          <div className="contact-links">
            {LINKS.map(({ href, label, icon }) => (
              <a
                key={label}
                href={href}
                target={href.startsWith('mailto') ? undefined : '_blank'}
                rel="noopener noreferrer"
                className="contact-link"
              >
                <span style={{ fontFamily: 'var(--mono)', fontSize: '0.78rem' }}>{icon}</span>
                {label}
              </a>
            ))}
          </div>
        </Reveal>
      </div>
    </div>
  );
}

// ── App ───────────────────────────────────────────────────────────
export default function App() {
  const [dark, setDark] = useState(false);

  useEffect(() => {
    document.body.classList.toggle('dark', dark);
    document.body.classList.toggle('light', !dark);
  }, [dark]);

  // Set initial class
  useEffect(() => {
    document.body.classList.add('light');
  }, []);

  return (
    <>
      <Nav dark={dark} onToggle={() => setDark(d => !d)} />
      <Hero />
      <About />
      <div className="divider" />
      <Skills />
      <div className="divider" />
      <Projects />
      <div className="divider" />
      <Education />
      <div className="divider" />
      <Contact />
      <footer>
        <span>© 2026 Masud Rana Mushfiq</span>
        <span>Built with React · Rajshahi, Bangladesh</span>
      </footer>
    </>
  );
}
