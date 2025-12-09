INSERT INTO recipes (title, description, cuisine, difficulty, diet, popularity, created_at) VALUES
('Smoky Chickpea Stew', 'A hearty stew with paprika, tomatoes, and leafy greens.', 'Mediterranean', 'Easy', 'Vegan', 20, NOW()),
('Miso Ginger Salmon', 'Sheet-pan salmon with miso glaze and charred broccoli.', 'Japanese', 'Medium', 'Pescatarian', 15, NOW()),
('Spiced Cauliflower Tacos', 'Roasted cauliflower with pickled onions and chipotle crema.', 'Mexican', 'Easy', 'Vegetarian', 25, NOW()),
('Lemon Herb Roast Chicken', 'Classic roast chicken with garlic butter and seasonal veg.', 'European', 'Medium', 'None', 30, NOW());

INSERT INTO cookbook_posts (title, content, author_name, created_at) VALUES
('Grandma\'s Apple Pie', 'Buttery crust with tart apples and a hint of cardamom.', 'Amira P.', NOW()),
('Weeknight Ramen Upgrade', 'Add miso, chili crisp, and jammy eggs to instant noodles.', 'Jordan K.', NOW());
