const selects = document.querySelectorAll('[data-medicine-select]');

selects.forEach((select) => {
    select.addEventListener('change', () => {
        const values = Array.from(selects).map((item) => item.value).filter(Boolean);
        selects.forEach((candidate) => {
            Array.from(candidate.options).forEach((option) => {
                if (!option.value || candidate.value === option.value) {
                    option.disabled = false;
                    return;
                }
                option.disabled = values.includes(option.value);
            });
        });
    });
});

const chatbotWidget = document.getElementById('chatbotWidget');
const chatbotToggle = document.getElementById('chatbotToggle');
const chatbotClose = document.getElementById('chatbotClose');
const chatForm = document.getElementById('chatForm');
const chatInput = document.getElementById('chatInput');
const chatMessages = document.getElementById('chatMessages');

const emergencyKeywords = [
    'chest pain',
    'breathing difficulty',
    'shortness of breath',
    'unconscious',
    'seizure',
    'stroke',
    'blood vomit',
    'black stool',
    'severe allergic',
    'swelling face',
    'suicide',
    'overdose'
];

const riskKeywords = [
    'pregnant',
    'pregnancy',
    'baby',
    'child',
    'kid',
    'elderly',
    'liver',
    'kidney',
    'heart',
    'blood thinner',
    'warfarin',
    'diabetes',
    'asthma',
    'ulcer'
];

const medicineAdvice = [
    {
        keywords: ['fever', 'fevor', 'temperature', 'bukhar'],
        medicine: 'Paracetamol/Acetaminophen',
        reply: 'For fever, many adults use Paracetamol/Acetaminophen as an over-the-counter option. Drink fluids, rest, and avoid taking more than one product that contains paracetamol.'
    },
    {
        keywords: ['headache', 'head pain', 'migraine'],
        medicine: 'Paracetamol for simple headache',
        reply: 'For a simple headache, Paracetamol may help. Ibuprofen can help some people, but avoid it if you have stomach ulcers, kidney disease, blood thinners, or aspirin sensitivity.'
    },
    {
        keywords: ['cough', 'khansi'],
        medicine: 'Cough syrup based on dry or chesty cough',
        reply: 'For cough, warm fluids and honey may help adults. A pharmacist can suggest a dry-cough or chesty-cough syrup after checking your symptoms.'
    },
    {
        keywords: ['allergy', 'sneezing', 'itching', 'runny nose'],
        medicine: 'Cetirizine',
        reply: 'For allergy symptoms, Cetirizine is a common non-prescription option, though it may cause drowsiness. Avoid driving if sleepy.'
    },
    {
        keywords: ['stomach', 'acidity', 'heartburn', 'gas'],
        medicine: 'Antacid',
        reply: 'For acidity or heartburn, antacids can give short-term relief. Avoid spicy meals, late-night eating, and lying down immediately after food.'
    },
    {
        keywords: ['body pain', 'muscle pain', 'joint pain'],
        medicine: 'Paracetamol, or pharmacist-approved pain relief',
        reply: 'For mild body pain, Paracetamol is often used. Anti-inflammatory medicines like Ibuprofen are not suitable for everyone, especially with ulcers, kidney disease, blood thinners, or heart problems.'
    },
    {
        keywords: ['diarrhea', 'loose motion', 'loose motions'],
        medicine: 'ORS for hydration',
        reply: 'For diarrhea, ORS is important to prevent dehydration. Avoid self-medicating antibiotics unless prescribed.'
    }
];

function addChatMessage(text, type) {
    if (!chatMessages) {
        return;
    }
    const message = document.createElement('div');
    message.className = type === 'user' ? 'user-message' : 'bot-message';
    message.textContent = text;
    chatMessages.appendChild(message);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function getAdvice(input) {
    const normalized = input.toLowerCase();
    const emergency = emergencyKeywords.find((keyword) => normalized.includes(keyword));
    if (emergency) {
        return 'Emergency warning detected: please seek urgent medical care now or contact local emergency services. Do not wait for online medicine advice when symptoms include ' + emergency + '.';
    }

    const match = medicineAdvice.find((item) => item.keywords.some((keyword) => normalized.includes(keyword)));
    const riskFound = riskKeywords.some((keyword) => normalized.includes(keyword));
    if (match) {
        const riskNote = riskFound
            ? ' Because you mentioned a risk factor, do not self-medicate. Please consult a doctor/pharmacist before taking any medicine.'
            : ' If symptoms are severe, last more than 2-3 days, or you already take other medicines, consult a doctor/pharmacist.';
        return match.reply + ' Suggested option: ' + match.medicine + '. Use the cart interaction checker before purchase.' + riskNote;
    }
    return 'I can guide common symptoms like fever, headache, cough, allergy, acidity, body pain, or diarrhea. Tell me the symptom, age group, duration, and any current medicines. For severe symptoms, pregnancy, children, chronic disease, or emergency warning signs, please consult a doctor or pharmacist.';
}

if (chatbotToggle && chatbotWidget) {
    chatbotToggle.addEventListener('click', () => chatbotWidget.classList.add('open'));
}

if (chatbotClose && chatbotWidget) {
    chatbotClose.addEventListener('click', () => chatbotWidget.classList.remove('open'));
}

if (chatForm && chatInput) {
    chatForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const question = chatInput.value.trim();
        if (!question) {
            return;
        }
        addChatMessage(question, 'user');
        chatInput.value = '';
        setTimeout(() => addChatMessage(getAdvice(question), 'bot'), 300);
    });
}

const prescriptionFile = document.getElementById('prescriptionFile');
const scanPrescriptionBtn = document.getElementById('scanPrescriptionBtn');
const ocrTextBox = document.getElementById('ocrTextBox');
const detectedMedicineForm = document.getElementById('detectedMedicineForm');
const detectedMedicineList = document.getElementById('detectedMedicineList');
const ocrProgressWrap = document.getElementById('ocrProgressWrap');
const ocrProgress = document.getElementById('ocrProgress');

function normalizePrescriptionText(value) {
    return value
        .toLowerCase()
        .replace(/(\d+)\s*(mg|ml|mcg|iu)/g, '$1$2')
        .replace(/[^a-z0-9]+/g, ' ')
        .trim();
}

function levenshteinDistance(a, b) {
    const matrix = Array.from({ length: b.length + 1 }, (_, index) => [index]);
    for (let index = 0; index <= a.length; index++) {
        matrix[0][index] = index;
    }

    for (let row = 1; row <= b.length; row++) {
        for (let column = 1; column <= a.length; column++) {
            matrix[row][column] = b.charAt(row - 1) === a.charAt(column - 1)
                ? matrix[row - 1][column - 1]
                : Math.min(
                    matrix[row - 1][column - 1] + 1,
                    matrix[row][column - 1] + 1,
                    matrix[row - 1][column] + 1
                );
        }
    }

    return matrix[b.length][a.length];
}

function textHasSimilarToken(token, normalizedText) {
    if (normalizedText.includes(token)) {
        return true;
    }

    if (token.length < 7) {
        return false;
    }

    return normalizedText
        .split(' ')
        .some((textToken) => textToken.length >= 7 && levenshteinDistance(token, textToken) <= 2);
}

function medicineMatchesText(medicine, normalizedText) {
    const ignoredTokens = new Set([
        'tab', 'tablet', 'tablets', 'cap', 'capsule', 'capsules', 'syp', 'syrup',
        'cream', 'drops', 'inhaler', 'solution', 'sachet', 'pen', 'mg', 'ml'
    ]);
    const names = [medicine.name, medicine.generic_name].filter(Boolean);

    return names.some((name) => {
        const normalizedName = normalizePrescriptionText(name);
        if (normalizedName.length >= 4 && normalizedText.includes(normalizedName)) {
            return true;
        }

        const tokens = normalizedName
            .split(' ')
            .filter((token) => token.length >= 5 && !ignoredTokens.has(token));

        if (!tokens.length) {
            return false;
        }

        const medicineTokenFound = tokens.some((token) => textHasSimilarToken(token, normalizedText));
        const doseTokens = normalizedName.match(/\b\d+(?:mg|ml|mcg|iu)\b/g) || [];
        const doseFound = doseTokens.length === 0 || doseTokens.some((token) => normalizedText.includes(token));

        return medicineTokenFound && doseFound;
    });
}

function fallbackPrescriptionMatches(normalizedText, medicines) {
    const feverTerms = ['fever', 'fevor', 'temperature', 'bukhar'];
    const looksLikeParacetamol = ['paracetamol', 'paracetmol', 'paracetamal', 'paracitamol', 'pracetamol']
        .some((token) => textHasSimilarToken(token, normalizedText));
    const feverDetected = feverTerms.some((term) => normalizedText.includes(term));

    if (!looksLikeParacetamol && !feverDetected) {
        return [];
    }

    return medicines.filter((medicine) => {
        const haystack = normalizePrescriptionText(`${medicine.name} ${medicine.generic_name || ''}`);
        return haystack.includes('paracetamol') || haystack.includes('acetaminophen');
    });
}

function renderDetectedMedicines(matches) {
    if (!detectedMedicineList || !detectedMedicineForm) {
        return;
    }

    detectedMedicineList.innerHTML = '';
    if (!matches.length) {
        detectedMedicineForm.classList.add('d-none');
        return;
    }

    matches.forEach((medicine) => {
        const available = Number(medicine.stock) > 0;
        const item = document.createElement('div');
        item.className = 'col-md-6';
        item.innerHTML = `
            <label class="detected-medicine-card d-block">
                <div class="d-flex justify-content-between gap-2">
                    <strong>${medicine.name}</strong>
                    <input class="form-check-input" type="checkbox" name="medicine_ids[]" value="${medicine.id}" ${available ? 'checked' : 'disabled'}>
                </div>
                <div class="text-muted small">${medicine.generic_name || 'Generic name not listed'}</div>
                <div class="mt-2">
                    <span class="badge text-bg-${available ? 'success' : 'danger'}">${available ? 'Available' : 'Out of stock'}</span>
                    ${medicine.prescription_required == 1 ? '<span class="badge text-bg-warning">Prescription required</span>' : ''}
                </div>
            </label>
        `;
        detectedMedicineList.appendChild(item);
    });

    detectedMedicineForm.classList.remove('d-none');
}

if (scanPrescriptionBtn && prescriptionFile && ocrTextBox) {
    scanPrescriptionBtn.addEventListener('click', async () => {
        const file = prescriptionFile.files && prescriptionFile.files[0];
        if (!file) {
            ocrTextBox.textContent = 'Please choose a prescription image first.';
            return;
        }

        if (!file.type.startsWith('image/')) {
            ocrTextBox.textContent = 'OCR reading is available for JPG and PNG images. PDF can still be uploaded for admin approval.';
            return;
        }

        if (!window.Tesseract) {
            ocrTextBox.textContent = 'OCR library is not loaded. Please check internet connection and refresh the page.';
            return;
        }

        scanPrescriptionBtn.disabled = true;
        ocrProgressWrap?.classList.remove('d-none');
        if (ocrProgress) {
            ocrProgress.style.width = '10%';
            ocrProgress.textContent = 'Scanning';
        }
        ocrTextBox.textContent = 'Reading prescription image...';
        renderDetectedMedicines([]);

        try {
            const result = await Tesseract.recognize(file, 'eng', {
                logger: (progress) => {
                    if (!ocrProgress || progress.status !== 'recognizing text') {
                        return;
                    }
                    const percent = Math.max(10, Math.round((progress.progress || 0) * 100));
                    ocrProgress.style.width = percent + '%';
                    ocrProgress.textContent = percent + '%';
                }
            });

            const extractedText = result.data.text.trim();
            ocrTextBox.textContent = extractedText || 'No readable text found. Try a clearer image.';

            const normalizedText = normalizePrescriptionText(extractedText);
            const medicines = window.RxSafeCheckPrescriptionMedicines || [];
            let matches = medicines.filter((medicine) => medicineMatchesText(medicine, normalizedText));
            if (!matches.length) {
                matches = fallbackPrescriptionMatches(normalizedText, medicines);
            }
            renderDetectedMedicines(matches);

            if (!matches.length && extractedText) {
                ocrTextBox.textContent = extractedText + '\n\nNo matching medicine found in your RxSafeCheck medicine database.';
            }
        } catch (error) {
            ocrTextBox.textContent = 'Could not read this image. Try a clearer prescription photo with good lighting.';
        } finally {
            scanPrescriptionBtn.disabled = false;
            if (ocrProgress) {
                ocrProgress.style.width = '100%';
                ocrProgress.textContent = 'Done';
            }
        }
    });
}
