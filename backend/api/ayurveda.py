from fastapi import APIRouter
from pydantic import BaseModel
from typing import List, Optional

router = APIRouter()

class Remedy(BaseModel):
    id: str
    category: str
    name: str
    description: str
    price: str
    term: str
    time_condition: str
    ingredients: List[str]
    method: str
    elaboration: str

# Mock database of remedies based on reference texts
remedies_db = [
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
]

@router.get("/remedies", response_model=List[Remedy])
def get_remedies():
    """Retrieve the list of Ayurvedic formulations and Elixirs."""
    return remedies_db

@router.get("/remedies/{remedy_id}", response_model=Remedy)
def get_remedy(remedy_id: str):
    """Retrieve a specific remedy by ID."""
    for r in remedies_db:
        if r["id"] == remedy_id:
            return r
    return {"error": "Remedy not found"}
