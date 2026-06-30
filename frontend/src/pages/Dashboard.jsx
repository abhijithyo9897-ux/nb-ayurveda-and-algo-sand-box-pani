import React from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight, Leaf, Cpu } from 'lucide-react';

export default function Dashboard() {
  return (
    <div style={{ display: 'flex', flexDirection: 'column', gap: '3rem' }}>
      <section style={{ textAlign: 'center', marginTop: '4rem' }}>
        <h1 style={{ fontSize: '3.5rem', marginBottom: '1.5rem' }}>
          Welcome to <span className="text-gradient">Bharat NBT</span>
        </h1>
        <p style={{ fontSize: '1.25rem', color: 'var(--color-text-muted)', maxWidth: '600px', margin: '0 auto 2rem' }}>
          The next big step in integrating ancient wisdom with quantum-linguistic computational architecture.
        </p>
        <div style={{ display: 'flex', gap: '1rem', justifyContent: 'center' }}>
          <Link to="/ayurveda" style={{ textDecoration: 'none' }}>
            <button className="btn btn-primary">
              Explore Ayurveda <ArrowRight size={18} />
            </button>
          </Link>
          <Link to="/algo" style={{ textDecoration: 'none' }}>
            <button className="btn btn-secondary">
              Try Algo Sandbox
            </button>
          </Link>
        </div>
      </section>

      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '2rem', marginTop: '3rem' }}>
        <div className="glass-panel card">
          <Leaf size={32} color="var(--color-accent)" style={{ marginBottom: '1rem' }} />
          <h3>Next Big Ayurveda & Elixir</h3>
          <p style={{ color: 'var(--color-text-muted)' }}>
            Discover natural formulations, from soothing mouthwashes to theoretical reproductive algorithms, sourced directly from Bharat's ancient repository.
          </p>
        </div>
        
        <div className="glass-panel card">
          <Cpu size={32} color="var(--color-secondary)" style={{ marginBottom: '1rem' }} />
          <h3>Quantum-Linguistic Database</h3>
          <p style={{ color: 'var(--color-text-muted)' }}>
            Experience the conceptual "Least Memory Usability" architecture. We map grammar to geometric coordinates for unforgeable digital tracking.
          </p>
        </div>
      </div>
    </div>
  );
}
