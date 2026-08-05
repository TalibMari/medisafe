USE if0_42582099_medisafe;

INSERT INTO categories (name, description)
SELECT 'Fever & Flu', 'Medicines for fever, cold, flu, and seasonal symptoms'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Fever & Flu');

INSERT INTO categories (name, description)
SELECT 'Gastrointestinal', 'Medicines for acidity, diarrhea, nausea, and digestive care'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Gastrointestinal');

INSERT INTO categories (name, description)
SELECT 'Respiratory Care', 'Medicines for cough, asthma, and breathing support'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Respiratory Care');

INSERT INTO categories (name, description)
SELECT 'Vitamins & Supplements', 'Vitamins, minerals, and nutritional supplements'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Vitamins & Supplements');

INSERT INTO categories (name, description)
SELECT 'Skin Care', 'Dermatology creams, antifungals, and wound care products'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Skin Care');

INSERT INTO categories (name, description)
SELECT 'Eye & Ear Care', 'Eye drops, ear drops, and related care products'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Eye & Ear Care');

INSERT INTO categories (name, description)
SELECT 'Women Health', 'Medicines and supplements for women health'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Women Health');

INSERT INTO categories (name, description)
SELECT 'First Aid', 'Antiseptic, wound care, and basic first-aid products'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'First Aid');

INSERT INTO categories (name, description)
SELECT 'Hypertension', 'Blood pressure management medicines'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE name = 'Hypertension');

INSERT INTO brands (name, manufacturer)
SELECT 'SafeCure', 'SafeCure Laboratories'
WHERE NOT EXISTS (SELECT 1 FROM brands WHERE name = 'SafeCure');

INSERT INTO brands (name, manufacturer)
SELECT 'PharmaLife', 'PharmaLife Pakistan'
WHERE NOT EXISTS (SELECT 1 FROM brands WHERE name = 'PharmaLife');

INSERT INTO brands (name, manufacturer)
SELECT 'WellCare', 'WellCare Pharma'
WHERE NOT EXISTS (SELECT 1 FROM brands WHERE name = 'WellCare');

INSERT INTO brands (name, manufacturer)
SELECT 'NutriPlus', 'NutriPlus Health'
WHERE NOT EXISTS (SELECT 1 FROM brands WHERE name = 'NutriPlus');

INSERT INTO medicines (category_id, brand_id, name, generic_name, disease, description, dosage, side_effects, price, stock, expiry_date, image_url, prescription_required)
SELECT c.id, b.id, x.name, x.generic_name, x.disease, x.description, x.dosage, x.side_effects, x.price, x.stock, x.expiry_date, x.image_url, x.prescription_required
FROM (
    SELECT 'Fever & Flu' category_name, 'SafeCure' brand_name, 'Paracetamol 500mg' name, 'Acetaminophen' generic_name, 'Fever, pain' disease, 'Common medicine used for fever and mild pain relief.' description, '500mg as advised by doctor/pharmacist' dosage, 'Nausea, rash, liver risk with overdose' side_effects, 85.00 price, 120 stock, '2028-01-31' expiry_date, 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=800&q=80' image_url, 0 prescription_required
    UNION ALL SELECT 'Fever & Flu', 'SafeCure', 'Paracetamol 650mg', 'Paracetamol', 'Fever, pain', 'Higher-strength paracetamol tablet used for fever and pain relief when advised.', '650mg as advised by doctor/pharmacist', 'Nausea, rash, liver risk with overdose', 110.00, 95, '2028-02-28', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Fever & Flu', 'SafeCure', 'Paracetamol Syrup 250mg/5ml', 'Paracetamol', 'Fever, pain', 'Paracetamol syrup used for fever and pain relief, especially when liquid dosage is needed.', 'Use dose as advised by doctor/pharmacist', 'Nausea, rash, liver risk with overdose', 135.00, 60, '2028-03-31', 'https://images.unsplash.com/photo-1600959907703-125ba1374a12?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Fever & Flu', 'WellCare', 'Cold Relief Tablets', 'Paracetamol + Chlorpheniramine + Phenylephrine', 'Cold, flu', 'Combination product for cold symptoms and fever relief.', 'Use as directed on label', 'Drowsiness, dry mouth, palpitations', 150.00, 65, '2027-11-30', 'https://images.unsplash.com/photo-1587854680352-936b22b91030?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Antibiotics', 'PharmaLife', 'Azithromycin 500mg', 'Azithromycin', 'Bacterial infection', 'Antibiotic used for selected bacterial infections with prescription.', 'As prescribed by doctor', 'Nausea, diarrhea, stomach pain', 520.00, 38, '2027-07-15', 'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Antibiotics', 'SafeCure', 'Cefixime 400mg', 'Cefixime', 'Bacterial infection', 'Cephalosporin antibiotic for selected infections.', 'As prescribed by doctor', 'Diarrhea, nausea, rash', 610.00, 30, '2027-05-20', 'https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Antibiotics', 'MediCore', 'Ciprofloxacin 500mg', 'Ciprofloxacin', 'Bacterial infection', 'Prescription antibiotic used for selected bacterial infections.', 'As prescribed by doctor', 'Nausea, tendon pain, dizziness', 390.00, 26, '2027-08-10', 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Gastrointestinal', 'WellCare', 'Omeprazole 20mg', 'Omeprazole', 'Acidity, GERD', 'Proton pump inhibitor used for acidity and reflux symptoms.', '20mg before meal as advised', 'Headache, nausea, abdominal pain', 210.00, 80, '2028-02-28', 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Gastrointestinal', 'SafeCure', 'Pantoprazole 40mg', 'Pantoprazole', 'Acidity, ulcer', 'Medicine used to reduce stomach acid.', '40mg before meal as advised', 'Headache, diarrhea, nausea', 260.00, 74, '2028-04-12', 'https://images.unsplash.com/photo-1587854680352-936b22b91030?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Gastrointestinal', 'NutriPlus', 'ORS Sachet', 'Oral Rehydration Salts', 'Dehydration, diarrhea', 'Oral rehydration salts used to replace fluids and electrolytes.', 'Mix one sachet in clean water as directed', 'Vomiting if taken too quickly', 45.00, 180, '2028-09-01', 'https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Gastrointestinal', 'WellCare', 'Loperamide 2mg', 'Loperamide', 'Diarrhea', 'Anti-diarrheal medicine for short-term symptom control.', 'As directed on label', 'Constipation, dizziness, stomach cramps', 95.00, 52, '2027-10-01', 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Respiratory Care', 'PharmaLife', 'Salbutamol Inhaler', 'Salbutamol', 'Asthma, wheezing', 'Bronchodilator inhaler used for wheezing and breathing difficulty.', 'Use as prescribed by doctor', 'Tremor, palpitations, headache', 680.00, 28, '2027-06-30', 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Respiratory Care', 'SafeCure', 'Montelukast 10mg', 'Montelukast', 'Asthma, allergy', 'Medicine used for allergy and asthma control under advice.', '10mg once daily as prescribed', 'Headache, stomach pain, mood changes', 430.00, 41, '2028-03-19', 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Respiratory Care', 'WellCare', 'Dextromethorphan Syrup', 'Dextromethorphan', 'Dry cough', 'Cough suppressant used for dry cough symptoms.', 'Use as directed on label', 'Drowsiness, dizziness, nausea', 180.00, 58, '2027-12-31', 'https://images.unsplash.com/photo-1600959907703-125ba1374a12?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Allergy', 'SafeCure', 'Loratadine 10mg', 'Loratadine', 'Allergy', 'Non-drowsy antihistamine for allergy symptoms.', '10mg once daily as advised', 'Headache, dry mouth, tiredness', 130.00, 90, '2028-05-01', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Allergy', 'WellCare', 'Fexofenadine 120mg', 'Fexofenadine', 'Allergy', 'Antihistamine used for hay fever and allergy symptoms.', '120mg once daily as advised', 'Headache, nausea, dizziness', 240.00, 72, '2028-01-10', 'https://images.unsplash.com/photo-1587854680352-936b22b91030?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Hypertension', 'PharmaLife', 'Amlodipine 5mg', 'Amlodipine', 'High blood pressure', 'Calcium channel blocker for blood pressure control.', 'As prescribed by doctor', 'Swelling ankles, flushing, dizziness', 190.00, 84, '2028-06-01', 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Hypertension', 'SafeCure', 'Losartan 50mg', 'Losartan Potassium', 'High blood pressure', 'ARB medicine used for hypertension management.', 'As prescribed by doctor', 'Dizziness, high potassium, fatigue', 260.00, 69, '2028-07-14', 'https://images.unsplash.com/photo-1579154204601-01588f351e67?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Heart Health', 'MediCore', 'Atorvastatin 20mg', 'Atorvastatin', 'High cholesterol', 'Statin medicine used to reduce cholesterol.', 'As prescribed by doctor', 'Muscle pain, liver enzyme changes, nausea', 340.00, 55, '2028-02-11', 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Heart Health', 'PharmaLife', 'Clopidogrel 75mg', 'Clopidogrel', 'Blood clot prevention', 'Antiplatelet medicine used for heart and stroke prevention plans.', 'As prescribed by doctor', 'Bleeding, bruising, stomach upset', 410.00, 49, '2027-09-25', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Diabetes Care', 'PharmaLife', 'Glimepiride 2mg', 'Glimepiride', 'Type 2 diabetes', 'Medicine used to help control blood sugar.', 'As prescribed by doctor', 'Low blood sugar, dizziness, nausea', 220.00, 64, '2028-03-08', 'https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Diabetes Care', 'LifeNova', 'Insulin Glargine Pen', 'Insulin Glargine', 'Diabetes', 'Long-acting insulin for diabetes management.', 'Dose as prescribed by doctor', 'Low blood sugar, injection site reaction', 1850.00, 18, '2027-04-28', 'https://images.unsplash.com/photo-1587854680352-936b22b91030?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Vitamins & Supplements', 'NutriPlus', 'Vitamin C 500mg', 'Ascorbic Acid', 'Vitamin supplement', 'Vitamin C supplement for nutritional support.', 'Once daily as advised', 'Stomach upset, diarrhea at high dose', 160.00, 140, '2028-10-10', 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Vitamins & Supplements', 'NutriPlus', 'Vitamin D3 2000 IU', 'Cholecalciferol', 'Vitamin D deficiency', 'Vitamin D supplement for bone and immune health support.', 'As advised by doctor/pharmacist', 'Nausea, high calcium with overdose', 300.00, 110, '2028-08-20', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Vitamins & Supplements', 'NutriPlus', 'Calcium + Vitamin D', 'Calcium Carbonate + Vitamin D3', 'Bone health', 'Supplement used for calcium and vitamin D support.', 'Once daily as advised', 'Constipation, bloating', 420.00, 88, '2028-06-06', 'https://images.unsplash.com/photo-1587854680352-936b22b91030?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Vitamins & Supplements', 'NutriPlus', 'Zinc Tablets', 'Zinc Sulfate', 'Zinc supplement', 'Zinc supplement for nutritional support.', 'As advised on label', 'Nausea, metallic taste', 145.00, 104, '2028-09-15', 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Skin Care', 'WellCare', 'Hydrocortisone Cream', 'Hydrocortisone', 'Skin inflammation', 'Mild steroid cream for selected skin inflammation.', 'Apply thin layer as advised', 'Skin thinning with prolonged use, irritation', 180.00, 46, '2027-11-05', 'https://images.unsplash.com/photo-1600959907703-125ba1374a12?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Skin Care', 'SafeCure', 'Clotrimazole Cream', 'Clotrimazole', 'Fungal skin infection', 'Antifungal cream for selected fungal skin infections.', 'Apply as directed', 'Skin irritation, redness, itching', 170.00, 57, '2028-01-18', 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Eye & Ear Care', 'WellCare', 'Artificial Tears', 'Carboxymethylcellulose', 'Dry eyes', 'Lubricating eye drops for dry eye symptoms.', 'Use as directed', 'Temporary blurred vision, irritation', 240.00, 44, '2027-12-12', 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Eye & Ear Care', 'PharmaLife', 'Ciprofloxacin Eye Drops', 'Ciprofloxacin', 'Eye infection', 'Prescription antibiotic eye drops for selected eye infections.', 'As prescribed by doctor', 'Eye irritation, burning, bitter taste', 260.00, 32, '2027-09-09', 'https://images.unsplash.com/photo-1550572017-edd951aa8f72?auto=format&fit=crop&w=800&q=80', 1
    UNION ALL SELECT 'Women Health', 'NutriPlus', 'Folic Acid 5mg', 'Folic Acid', 'Pregnancy supplement, deficiency', 'Folic acid supplement used for deficiency and pregnancy planning under advice.', 'As advised by doctor', 'Nausea, bloating, bitter taste', 90.00, 150, '2028-12-01', 'https://images.unsplash.com/photo-1585435557343-3b092031a831?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Women Health', 'NutriPlus', 'Ferrous Sulfate Tablets', 'Ferrous Sulfate', 'Iron deficiency', 'Iron supplement used for iron deficiency anemia support.', 'As advised by doctor', 'Constipation, dark stool, stomach upset', 125.00, 100, '2028-07-07', 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'Pain Relief', 'CareWell', 'Mefenamic Acid 250mg', 'Mefenamic Acid', 'Pain, menstrual pain', 'NSAID pain reliever used for short-term pain under advice.', 'As directed by doctor/pharmacist', 'Stomach pain, nausea, bleeding risk', 170.00, 45, '2027-10-22', 'https://images.unsplash.com/photo-1471864190281-a93a3070b6de?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'First Aid', 'SafeCure', 'Povidone Iodine Solution', 'Povidone Iodine', 'Wound antiseptic', 'Antiseptic solution for minor cuts and wound cleaning.', 'Apply externally as directed', 'Skin irritation, staining', 135.00, 75, '2028-04-04', 'https://images.unsplash.com/photo-1607619056574-7b8d3ee536b2?auto=format&fit=crop&w=800&q=80', 0
    UNION ALL SELECT 'First Aid', 'WellCare', 'Sterile Gauze Pads', 'Sterile Gauze', 'Wound care', 'Sterile gauze pads for dressing minor wounds.', 'Use externally as needed', 'No medicinal side effects recorded', 70.00, 160, '2029-01-01', 'https://images.unsplash.com/photo-1587854680352-936b22b91030?auto=format&fit=crop&w=800&q=80', 0
) x
JOIN categories c ON c.name = x.category_name
JOIN brands b ON b.name = x.brand_name
WHERE NOT EXISTS (SELECT 1 FROM medicines m WHERE m.name = x.name);
