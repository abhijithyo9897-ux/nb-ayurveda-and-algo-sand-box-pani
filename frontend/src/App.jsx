import React, { useEffect } from 'react';
import { BrowserRouter as Router, Routes, Route, Link, useLocation } from 'react-router-dom';
import { Activity, Beaker, Hexagon } from 'lucide-react';
import Dashboard from './pages/Dashboard';
import AyurvedaHub from './pages/AyurvedaHub';
import AlgoSandbox from './pages/AlgoSandbox';

function Navigation() {
  const location = useLocation();
  
  const handleThemeToggle = async (e) => {
    e.preventDefault(); 
    
    const themes = ['slate', 'pastel', 'light-neon', 'dark-neon'];
    const currentTheme = document.documentElement.getAttribute('data-theme') || 'slate';
    const currentIndex = themes.indexOf(currentTheme);
    const nextIndex = (currentIndex + 1) % themes.length;
    const newTheme = themes[nextIndex];
    
    document.documentElement.setAttribute('data-theme', newTheme);
    
    try {
      await fetch('http://localhost:8000/api/theme', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name: newTheme })
      });
      console.log('Theme synced with backend:', newTheme);
    } catch (err) {
      console.error('Failed to sync theme with backend:', err);
    }
  };
  
  return (
    <nav className="navbar">
      <Link to="/" onClick={handleThemeToggle} className="nav-brand text-gradient" style={{ cursor: 'pointer', title: 'Toggle Theme' }}>
        <Hexagon size={28} />
        Bharat NBT
      </Link>
      <div className="nav-links">
        <Link to="/ayurveda" className={`nav-link ${location.pathname === '/ayurveda' ? 'active' : ''}`}>
          <div style={{display: 'flex', alignItems: 'center', gap: '0.25rem'}}>
            <Activity size={18} /> Ayurveda
          </div>
        </Link>
        <Link to="/algo" className={`nav-link ${location.pathname === '/algo' ? 'active' : ''}`}>
          <div style={{display: 'flex', alignItems: 'center', gap: '0.25rem'}}>
            <Beaker size={18} /> Algo Sandbox
          </div>
        </Link>
      </div>
    </nav>
  );
}

function App() {
  useEffect(() => {
    const handleMouseMove = (e) => {
      const x = (e.clientX / window.innerWidth) * 100;
      const y = (e.clientY / window.innerHeight) * 100;
      document.documentElement.style.setProperty('--mouse-x', `${x}%`);
      document.documentElement.style.setProperty('--mouse-y', `${y}%`);
    };
    
    window.addEventListener('mousemove', handleMouseMove);
    return () => window.removeEventListener('mousemove', handleMouseMove);
  }, []);

  return (
    <Router>
      <div className="app-container">
        <Navigation />
        <main className="main-content">
          <Routes>
            <Route path="/" element={<Dashboard />} />
            <Route path="/ayurveda" element={<AyurvedaHub />} />
            <Route path="/algo" element={<AlgoSandbox />} />
          </Routes>
        </main>
      </div>
    </Router>
  );
}

export default App;
