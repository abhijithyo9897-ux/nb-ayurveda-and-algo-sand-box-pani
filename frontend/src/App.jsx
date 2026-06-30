import React from 'react';
import { BrowserRouter as Router, Routes, Route, Link, useLocation } from 'react-router-dom';
import { Activity, Beaker, Hexagon } from 'lucide-react';
import Dashboard from './pages/Dashboard';
import AyurvedaHub from './pages/AyurvedaHub';
import AlgoSandbox from './pages/AlgoSandbox';

function Navigation() {
  const location = useLocation();
  
  return (
    <nav className="navbar">
      <Link to="/" className="nav-brand text-gradient">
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
