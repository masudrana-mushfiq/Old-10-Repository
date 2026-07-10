# Masud Rana Mushfiq — Portfolio (React)

A professional portfolio built with React. Features a dark/light theme toggle, smooth scroll reveal animations, and a fully responsive layout.

## 🚀 Getting Started

### Prerequisites
- Node.js 16+ installed
- npm or yarn

### Installation & Run

```bash
# 1. Install dependencies
npm install

# 2. Start development server
npm start
```

Then open [http://localhost:3000](http://localhost:3000) in your browser.

### Build for Production

```bash
npm run build
```

The `build/` folder contains the production-ready static files.

## 📁 Project Structure

```
portfolio-react/
├── public/
│   └── index.html
├── src/
│   ├── App.jsx        ← All components (Nav, Hero, About, Skills, Projects, Education, Contact)
│   ├── index.css      ← Global styles + CSS variables for light/dark themes
│   └── index.js       ← React entry point
└── package.json
```

## 🎨 Features

- **Dark / Light theme** — toggle button in the top-right nav corner
- **Scroll reveal animations** — elements fade in as you scroll
- **Responsive design** — works on mobile, tablet, and desktop
- **Editorial typography** — Playfair Display + DM Sans + DM Mono
- **Hover interactions** — project cards, skill categories, buttons
- **All 6 pinned GitHub repos** showcased with tech pills

## 🌐 Deploy to GitHub Pages

```bash
npm install --save-dev gh-pages

# Add to package.json scripts:
# "predeploy": "npm run build",
# "deploy": "gh-pages -d build"

# Add homepage field to package.json:
# "homepage": "https://MasudRanaMushfiq.github.io/portfolio"

npm run deploy
```

## ✏️ Customization

- **Projects**: Edit the `PROJECTS` array in `src/App.jsx`
- **Skills**: Edit the `SKILLS` array in `src/App.jsx`
- **Colors**: Edit CSS variables in `src/index.css` under `body.light` and `body.dark`
- **Fonts**: Update the Google Fonts link in `public/index.html`
"# Portfolio" 
