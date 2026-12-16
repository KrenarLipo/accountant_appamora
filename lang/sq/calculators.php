<?php

return [

    'common' => [
        'breadcrumb' => 'Kalkulatorë',
        'by_team' => 'Përgatitur nga ekipi AppAmora',
        'checked_on' => 'Shifrat u kontrolluan më :date',
        'updated_on' => 'Përditësuar më :date',
        'how_title' => 'Si bëhet llogaritja',
        'sources_title' => 'Burimet zyrtare',
        'faq_title' => 'Pyetje të shpeshta',
        'disclaimer_title' => 'E rëndësishme',
        'cta_title' => 'Dini ku shkojnë paratë tuaja çdo muaj',
        'cta_text' => 'Accountant tregon të ardhurat, shpenzimet dhe buxhetin tuaj në një vend, dhe ju paralajmëron para se të mbarojë buxheti.',
        'cta_button' => 'Ndiq shpenzimet dhe buxhetin falas me Accountant',
        'other_calculators' => 'Kalkulatorë të tjerë falas',
        'invalid' => 'Ju lutemi kontrolloni këtë vlerë.',
        'calculate' => 'Llogarit',
        'example_note' => 'Vlera shembull — ndryshojini dhe shtypni Llogarit.',
    ],

    'index' => [
        'title' => 'Kalkulatorë financiarë falas: paga neto, kredia, inflacioni | Accountant',
        'description' => 'Kalkulatorë falas: llogarit pagën neto në Shqipëri (nga bruto në neto), kalkulator kredie dhe kredie për shtëpi me tabelë amortizimi, dhe kalkulator inflacioni me të dhëna zyrtare të INSTAT.',
        'h1' => 'Kalkulatorë financiarë falas',
        'intro' => 'Përgjigje të shpejta për pyetjet e përditshme për paratë, bazuar në shifra zyrtare shqiptare. Pa nevojë për regjistrim.',
    ],

    'salary' => [
        'card' => 'Nga paga bruto në pagën neto, me normat e tatimit dhe kontributeve për 2026.',
        'title' => 'Llogarit pagën neto 2026 – nga bruto në neto | Accountant',
        'description' => 'Llogarit pagën neto në Shqipëri për vitin 2026: tatimi mbi të ardhurat (TAP), sigurimet shoqërore dhe shëndetësore, dhe kostoja për punëdhënësin. Norma nga burime zyrtare.',
        'h1' => 'Llogarit pagën neto (2026)',
        'intro' => 'Shkruani pagën bruto mujore për të parë kontributet, tatimin mbi të ardhurat dhe pagën neto të një të punësuari me kohë të plotë në Shqipëri, si dhe koston totale për punëdhënësin.',
        'how' => [
            'Sigurimet shoqërore: 9,5% e pagës bruto paguhet nga punonjësi dhe 15% nga punëdhënësi. Llogariten mbi të paktën pagën minimale (50.000 lekë) dhe jo më shumë se paga maksimale (186.416 lekë në muaj për 2026).',
            'Sigurimet shëndetësore: 1,7% nga punonjësi dhe 1,7% nga punëdhënësi, mbi gjithë pagën bruto (të paktën paga minimale, pa kufi të sipërm).',
            'Tatimi mbi të ardhurat (TAP): nga paga bruto zbritet fillimisht një shumë personale mujore — 50.000 lekë nëse paga është deri në 50.000, 35.000 lekë nëse është 50.001–60.000 dhe 30.000 lekë mbi këtë shumë. Pjesa që mbetet tatohet me 13% deri në 170.000 lekë në muaj dhe me 23% mbi të.',
            'Paga neto = paga bruto − sigurimet shoqërore të punonjësit − sigurimet shëndetësore të punonjësit − tatimi mbi të ardhurat. Shumat rrumbullakosen në lekë të plota.',
        ],
        'disclaimer' => 'Rezultati është një vlerësim për një punë me kohë të plotë (kontratë mbi 87 orë në muaj), ku zbritja personale kërkohet te ky punëdhënës. Nuk përfshin zbritjet vjetore për fëmijët ose arsimin, rregullat për kohë të pjesshme, punën te disa punëdhënës apo regjimet e veçanta. Lista e pagesës mund të ndryshojë; për një përgjigje zyrtare pyesni punëdhënësin, një kontabilist ose Administratën Tatimore.',
        'faq' => [
            ['Sa është paga minimale në Shqipëri në 2026?', 'Nga 1 janari 2026 paga minimale mujore në shkallë vendi është 50.000 lekë, sipas vendimit të Këshillit të Ministrave dhe njoftimit të Administratës Tatimore të datës 14 janar 2026.'],
            ['Tatimi llogaritet mbi pagën bruto apo neto?', 'Mbi pagën bruto. Fillimisht zbritet shuma personale mujore (50.000, 35.000 ose 30.000 lekë sipas pagës), dhe pjesa tjetër tatohet me 13% deri në 170.000 lekë dhe me 23% mbi të.'],
            ['Pse sigurimet shoqërore nuk rriten mbi 186.416 lekë?', 'Sigurimet shoqërore llogariten vetëm deri te paga maksimale mujore, që nga 1 janari 2026 është 186.416 lekë. Sigurimet shëndetësore nuk e kanë këtë kufi.'],
            ['A e përfshin kalkulatori zbritjen për fëmijët?', 'Jo. Zbritja vjetore prej 48.000 lekësh për çdo fëmijë në ngarkim nën 18 vjeç kërkohet përmes deklaratës vjetore të të ardhurave, jo në listëpagesën mujore.'],
        ],
    ],

    'loan' => [
        'card' => 'Kësti mujor, interesi total dhe tabela e plotë e amortizimit.',
        'title' => 'Kalkulator kredie – kësti mujor dhe interesi | Accountant',
        'description' => 'Kalkulator kredie falas: shikoni këstin mujor, interesin total dhe tabelën e amortizimit vit pas viti për çdo shumë, normë interesi dhe afat.',
        'h1' => 'Kalkulator kredie',
        'intro' => 'Shkruani shumën, normën vjetore të interesit dhe afatin për të parë këstin mujor, sa interes paguani gjithsej dhe si ulet borxhi çdo vit.',
        'how' => [
            'Kalkulatori përdor këste mujore të barabarta (anuitet), metodën që përdorin shumica e bankave për kreditë me interes fiks.',
            'Çdo muaj interesi është borxhi i mbetur × norma vjetore ÷ 12. Pjesa tjetër e këstit shlyen borxhin, ndaj këstet e para janë kryesisht interes dhe ato të fundit kryesisht shlyerje.',
            'Kësti mujor = shuma × r × (1 + r)^n ÷ ((1 + r)^n − 1), ku r është norma mujore dhe n numri i muajve. Me interes 0%, shuma thjesht ndahet me numrin e muajve.',
        ],
        'disclaimer' => 'Ky është një vlerësim për një normë interesi fikse. Ofertat reale mund të kenë tarifa, sigurime, normë të ndryshueshme ose mënyrë tjetër shlyerjeje, që e ndryshojnë koston. Krahasoni koston e plotë në ofertën zyrtare të bankës para se të nënshkruani. Ky është informacion i përgjithshëm, jo këshillë financiare.',
        'faq' => [
            ['Si llogaritet kësti mujor i kredisë?', 'Me këste mujore të barabarta: formula e shpërndan shumën dhe interesin në mënyrë që çdo këst të jetë i njëjtë, ndërsa pjesa e interesit ulet me kalimin e kohës.'],
            ['Pse paguaj më shumë interes në fillim?', 'Interesi llogaritet mbi borxhin që ende nuk është shlyer. Në fillim borxhi është më i madh, ndaj një pjesë më e madhe e këstit shkon për interes.'],
            ['A e bën më të lirë kredinë një afat më i gjatë?', 'E ul këstin mujor, por rrit interesin total, sepse paratë i merrni hua për më gjatë. Provoni të dy afatet në kalkulator për t’i krahasuar.'],
            ['Cilën normë interesi duhet të shkruaj?', 'Shkruani normën vjetore nga oferta e bankës. Kërkoni edhe koston totale të kredisë, përfshirë tarifat, që t’i krahasoni ofertat në mënyrë të drejtë.'],
        ],
    ],

    'home-loan' => [
        'card' => 'Kësti mujor për një kredi shtëpie për 10, 20 ose 30 vjet.',
        'title' => 'Kalkulator kredie për shtëpi – kësti mujor | Accountant',
        'description' => 'Kalkulator falas për kredinë për shtëpi: kësti mujor, interesi total dhe tabela vjetore e amortizimit për çdo çmim, normë dhe afat.',
        'h1' => 'Kalkulator kredie për shtëpi',
        'intro' => 'Shikoni sa do t’ju kushtonte një kredi për shtëpi çdo muaj dhe gjithsej. Ndryshoni shumën, normën ose afatin për të krahasuar skenarë para se të flisni me bankën.',
        'how' => [
            'Kreditë për shtëpi zakonisht shlyhen me këste mujore të barabarta për një afat të gjatë, shpesh 15 deri në 30 vjet.',
            'Çdo muaj interesi është borxhi i mbetur × norma vjetore ÷ 12; pjesa tjetër e këstit ul borxhin.',
            'Një afat më i gjatë do të thotë këst më i vogël, por shumë më tepër interes gjithsej. Një paradhënie më e madhe i ul të dyja.',
        ],
        'disclaimer' => 'Rezultati është një vlerësim me normë fikse. Ofertat për kredi shtëpie shpesh përfshijnë tarifa, sigurim të pronës, kosto vlerësimi ose një normë që ndryshon me kohën. Kërkojini bankës koston e plotë dhe planin e shlyerjes me shkrim. Ky është informacion i përgjithshëm, jo këshillë financiare.',
        'faq' => [
            ['Sa kredi mund të marr për një shtëpi?', 'Bankat shikojnë të ardhurat dhe borxhet e tjera. Një rregull i përgjithshëm është që të gjitha këstet e kredive të mos kalojnë rreth një të tretën e të ardhurave neto mujore, por çdo bankë vendos kufijtë e vet.'],
            ['A është më mirë një kredi 30-vjeçare se një 20-vjeçare?', 'Për 30 vjet kësti mujor është më i ulët, por interesi total është shumë më i lartë. Krahasoni të dyja në kalkulator dhe zgjidhni një këst që lë hapësirë në buxhetin tuaj.'],
            ['Normë interesi fikse apo e ndryshueshme?', 'Me normë fikse kësti mbetet i njëjtë. Me normë të ndryshueshme ai mund të rritet ose të ulet kur ndryshojnë normat e tregut. Ky kalkulator supozon një normë fikse.'],
            ['Çfarë kostosh të tjera ka një kredi për shtëpi?', 'Shpesh një tarifë bankare, vlerësimi i pronës, sigurimi dhe kostot e noterit. Shtojini te kostoja totale kur krahasoni ofertat.'],
        ],
    ],

    'inflation' => [
        'card' => 'Sa vlen sot një shumë parash nga një vit i kaluar.',
        'title' => 'Kalkulator inflacioni – sa vlejnë paratë sot | Accountant',
        'description' => 'Kalkulator inflacioni falas për Shqipërinë: sa vlen një shumë nga një vit i kaluar me çmimet e një viti tjetër, me të dhënat zyrtare vjetore të INSTAT për çmimet e konsumit.',
        'h1' => 'Kalkulator inflacioni',
        'intro' => 'Zbuloni sa vlen një shumë parash nga një vit me çmimet e një viti tjetër, duke përdorur të dhënat zyrtare të INSTAT për çmimet e konsumit.',
        'how' => [
            'Kalkulatori përdor ndryshimin mesatar vjetor të indeksit të çmimeve të konsumit (gjithsej) nga INSTAT për çdo vit.',
            'Për ta çuar një shumë përpara në kohë, ajo shumëzohet me ndryshimin e çmimeve të çdo viti ndërmjet. Për ta kthyer pas, pjesëtohet.',
            'Shembull: nëse çmimet u rritën 2,2% në 2024 dhe 2,2% në 2025, 100.000 lekë të vitit 2023 vlejnë rreth 104.500 lekë me çmimet e 2025.',
        ],
        'disclaimer' => 'Rezultati përdor mesataret vjetore për gjithë shportën e mallrave dhe shërbimeve, ndaj kostot tuaja (për shembull qiraja ose ushqimet) mund të kenë ndryshuar më shumë ose më pak. Është një vlerësim vetëm për informim.',
        'faq' => [
            ['Çfarë është inflacioni?', 'Inflacioni është rritja e përgjithshme e çmimeve me kalimin e kohës. Kur çmimet rriten, me të njëjtën shumë parash blini më pak.'],
            ['Nga vijnë të dhënat?', 'Nga INSTAT, Instituti i Statistikave i Shqipërisë: ndryshimi mesatar vjetor i indeksit të çmimeve të konsumit (ICK) për të gjithë artikujt.'],
            ['Sa ishte inflacioni në Shqipëri në 2025?', 'Sipas INSTAT, rritja mesatare vjetore e çmimeve të konsumit në vitin 2025 ishte 2,2%, njësoj si në 2024.'],
            ['Si t’i mbroj kursimet nga inflacioni?', 'Dini ku shkojnë paratë tuaja, mbani një buxhet dhe krahasoni interesin që fitoni me inflacionin. Nëse kursimet fitojnë më pak se inflacioni, fuqia e tyre blerëse ulet.'],
        ],
    ],

];
