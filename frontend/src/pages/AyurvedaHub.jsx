import React, { useState, useEffect } from 'react';
import { Package, Clock, ShieldCheck, ChevronRight, Info } from 'lucide-react';
import './AyurvedaHub.css';

const remedies_db = [
  {
      "id": "item-001",
      "category": "Oral Care",
      "name": "The Daily Soothe Base",
      "description": "Natural mouthwash for sensitive gums. Reduces bacteria and calms inflammation.",
      "price": "₹ 499.00",
      "term": "Monthly Subscription",
      "time_condition": "Requires 30 seconds daily use. Stable for 1 week in sealed jar.",
      "ingredients": ["1 cup Filtered Water", "1 tsp Himalayan Pink Salt", "1 tsp Baking Soda", "2-3 drops Peppermint Essential Oil"],
      "method": "Stir salt and baking soda into lukewarm water until dissolved. Add essential oil and shake. Swish for 30 seconds.",
      "elaboration": "This recipe focuses on reducing bacteria and calming inflammation without the sting of alcohol-based commercial products. Salt is a natural disinfectant and helps reduce gum swelling through osmosis. Baking soda neutralizes the acids in your mouth that cause odor and helps gently break down plaque."
  },
  {
      "id": "item-002",
      "category": "Oral Care",
      "name": "The Oil Pulling Alternative",
      "description": "Traditional method that pulls bacteria out of the gum line without friction.",
      "price": "₹ 899.00",
      "term": "One-time Purchase (500ml)",
      "time_condition": "Daily use, 5-15 minutes. Results visible in 14 days.",
      "ingredients": ["1 tablespoon Organic Virgin Coconut Oil"],
      "method": "Swish gently through teeth for 5 to 15 minutes. Spit into trash and rinse with warm water.",
      "elaboration": "Since sensitive gums are too painful for a brush, Oil Pulling is a traditional method that pulls bacteria out of the gum line without any friction. The lauric acid in coconut oil is excellent at killing Streptococcus mutans, the primary bacteria responsible for tooth decay and odor."
  },
  {
      "id": "item-003",
      "category": "Ecological Memorial",
      "name": "Next Big Fertilisation (Tree Tag)",
      "description": "Using human remains to nourish trees as a living memorial, solving funeral industry land crisis.",
      "price": "₹ 1,50,000.00",
      "term": "Lifetime Protection",
      "time_condition": "Permanent conservation. Requires initial natural organic reduction.",
      "ingredients": ["Natural Organic Reduction", "Native Tree Sapling", "QR-enabled Memorial Dog Tag"],
      "method": "Pre-compose remains into balanced, microbe-rich soil. Plant sapling. Attach memorial tag.",
      "elaboration": "Transforms the traditional cemetery model into a self-sustaining economic and ecological engine. By using a simple, non-invasive tag on a tree, the land is legally protected from future development. The tree acts as a living monument, and the burial fees fund permanent reforestation and land conservation."
  },
  {
      "id": "item-004",
      "category": "Culinary Innovation",
      "name": "Budli (The Bharat Burger)",
      "description": "A brilliant handheld slider fusing a soft idli bun with a crispy medu vada patty and potato masala.",
      "price": "₹ 149.00",
      "term": "Per Unit / Cloud Kitchen",
      "time_condition": "Consume immediately while hot. Prep time: 10 mins.",
      "ingredients": ["Idli (Thread-cut)", "Medu Vada (Hollow center)", "Potato Masala", "Tomato Chutney", "Nariyal (Coconut) Chutney"],
      "method": "Thread-cut cooled idli. Slather bottom with Nariyal chutney. Place Vada. Anchor Potato Masala in Vada hole. Slather top with Tomato chutney.",
      "elaboration": "The Ultimate Texture Contrast: The soft, pillowy cloud of the steam-cut idli paired with the deep-fried crunch of a fresh medu vada mimics the classic soft bun / crispy patty dynamic perfectly. The hollow center anchors the loose potato masala, preventing it from squeezing out the sides."
  }
];

export default function AyurvedaHub() {
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    // Simulate network delay
    const timer = setTimeout(() => {
      setLoading(false);
    }, 400);
    return () => clearTimeout(timer);
  }, []);

  return (
    <div className="hub-container">
      <div className="hub-header">
        <div className="badge">Bharat NBT Project</div>
        <h1 className="title">Ayurveda & Formulations</h1>
        <p className="subtitle">
          Explore our collection of natural remedies, ecological solutions, and Next Big Elixirs.
          Curated with precision, driven by ancient wisdom.
        </p>
      </div>

      {loading ? (
        <div className="loading-state">
          <div className="spinner"></div>
          <p>Loading database...</p>
        </div>
      ) : (
        <div className="grid">
          {remedies_db.map(remedy => (
            <div key={remedy.id} className="vercel-card">
              
              <div className="card-header">
                <span className="category">{remedy.category}</span>
                <div className="price-tag">
                  {remedy.price}
                </div>
              </div>

              <h2 className="card-title">{remedy.name}</h2>
              <p className="card-desc">{remedy.description}</p>

              <div className="meta-grid">
                <div className="meta-item">
                  <ShieldCheck size={14} />
                  <span>{remedy.term}</span>
                </div>
                <div className="meta-item">
                  <Clock size={14} />
                  <span>{remedy.time_condition}</span>
                </div>
              </div>

              <div className="divider" />

              <div className="section">
                <h3><Info size={14} style={{display: 'inline', marginRight: '4px', verticalAlign: '-2px'}}/> Detailed Elaboration</h3>
                <p className="elaboration">{remedy.elaboration}</p>
              </div>

              <div className="section ingredients-method">
                <div>
                  <h3>Ingredients</h3>
                  <ul>
                    {remedy.ingredients.map((ing, idx) => (
                      <li key={idx}>{ing}</li>
                    ))}
                  </ul>
                </div>
                <div>
                  <h3>Method</h3>
                  <p>{remedy.method}</p>
                </div>
              </div>

              <div className="card-footer">
                <button className="btn-vercel">
                  Deploy Configuration <ChevronRight size={14} />
                </button>
              </div>
            </div>
          ))}
        </div>
      )}
    </div>
  );
}
