// Courses Page JavaScript
document.addEventListener('DOMContentLoaded', function() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const courseCards = document.querySelectorAll('.course-card');
    const sortSelect = document.getElementById('sortCourses');
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const filter = this.dataset.filter;
            courseCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
    sortSelect.addEventListener('change', function() {
        const sortValue = this.value;
        const container = document.querySelector('.courses-container');
        const cards = Array.from(courseCards);
        
        cards.sort((a, b) => {
            switch(sortValue) {
                case 'newest':
                    return 0; 
                case 'rating':
                    const ratingA = parseFloat(a.querySelector('.fa-star').parentElement.textContent.match(/[\d.]+/)[0]);
                    const ratingB = parseFloat(b.querySelector('.fa-star').parentElement.textContent.match(/[\d.]+/)[0]);
                    return ratingB - ratingA;
                case 'price-low':
                    const priceA = parseFloat(a.querySelector('.discount-price').textContent.replace(/[^0-9.]/g, ''));
                    const priceB = parseFloat(b.querySelector('.discount-price').textContent.replace(/[^0-9.]/g, ''));
                    return priceA - priceB;
                case 'price-high':
                    const priceA2 = parseFloat(a.querySelector('.discount-price').textContent.replace(/[^0-9.]/g, ''));
                    const priceB2 = parseFloat(b.querySelector('.discount-price').textContent.replace(/[^0-9.]/g, ''));
                    return priceB2 - priceA2;
                default: 
                    const studentsA = parseInt(a.querySelector('.fa-users').parentElement.textContent.replace(/[^0-9]/g, ''));
                    const studentsB = parseInt(b.querySelector('.fa-users').parentElement.textContent.replace(/[^0-9]/g, ''));
                    return studentsB - studentsA;
            }
        });
        cards.forEach(card => {
            container.appendChild(card);
        });
    });
    const enrollButtons = document.querySelectorAll('.enroll-btn');
    const modal = document.getElementById('courseModal');
    const closeModal = document.querySelector('.close-modal');
    const modalContent = document.getElementById('modalContent');
    
    enrollButtons.forEach(button => {
        button.addEventListener('click', function() {
            const course = this.dataset.course;
            showCourseModal(course);
        });
    });
    
    function showCourseModal(course) {
        const courseData = {
            cyber: {
                title: 'Cyber Security Professional',
                description: 'Learn network security, ethical hacking, encryption, and protection techniques to secure digital assets.',
                instructor: 'Prof. Elieza mwakyoma',
                duration: '40 Hours',
                price: '$299.99',
                modules: ['Network Security Basics', 'Encryption Technologies', 'Ethical Hacking', 'Threat Prevention']
            },
            cloud: {
                title: 'AWS & Azure Cloud Master',
                description: 'Master cloud platforms including AWS, Azure, and Google Cloud for scalable solutions.',
                instructor: 'Prof. Shamilah Omary',
                duration: '35 Hours',
                price: '$249.99',
                modules: ['AWS Fundamentals', 'Azure Services', 'Cloud Architecture', 'DevOps in Cloud']
            },
            it: {
                title: 'Computer Fundamentals & IT Basics',
                description: 'Learn basic IT concepts, hardware, software fundamentals, and system administration.',
                instructor: 'Prof. Poul maguta',
                duration: '30 Hours',
                price: '$149.99',
                modules: ['Computer Hardware', 'Operating Systems', 'Software Installation', 'System Maintenance']
            },
            network: {
                title: 'Networking Protocols & Infrastructure',
                description: 'Understanding networking protocols, infrastructure, and communication systems.',
                instructor: 'Prof. Mkama magai',
                duration: '45 Hours',
                price: '$199.99',
                modules: ['TCP/IP Protocols', 'Network Design', 'Wireless Networking', 'Network Security']
            },
            database: {
                title: 'SQL & NoSQL Database Administration',
                description: 'Learn SQL, NoSQL, database design principles, and data management techniques.',
                instructor: 'Prof. Marry Chacha',
                duration: '50 Hours',
                price: '$279.99',
                modules: ['SQL Fundamentals', 'Database Design', 'NoSQL Databases', 'Performance Tuning']
            },
            maintenance: {
                title: 'Hardware Troubleshooting & Repair',
                description: 'Learn hardware troubleshooting, system maintenance, and performance optimization.',
                instructor: 'Prof. Mkama Magai',
                duration: '25 Hours',
                price: '$179.99',
                modules: ['PC Assembly', 'Troubleshooting', 'Hardware Upgrades', 'System Optimization']
            }
        };
        
        const data = courseData[course] || courseData.cyber;
        
        modalContent.innerHTML = `
            <h2>${data.title}</h2>
            <p class="modal-description">${data.description}</p>
            
            <div class="modal-details">
                <div class="detail-item">
                    <i class="fas fa-user"></i>
                    <span><strong>Instructor:</strong> ${data.instructor}</span>
                </div>
                <div class="detail-item">
                    <i class="fas fa-clock"></i>
                    <span><strong>Duration:</strong> ${data.duration}</span>
                </div>
                <div class="detail-item">
                    <i class="fas fa-dollar-sign"></i>
                    <span><strong>Price:</strong> ${data.price}</span>
                </div>
            </div>
            
            <div class="modal-modules">
                <h3>Course Modules</h3>
                <ul>
                    ${data.modules.map(module => `<li><i class="fas fa-check"></i> ${module}</li>`).join('')}
                </ul>
            </div>
            
            <div class="modal-actions">
                <button class="btn btn-primary" id="confirmEnroll">Enroll Now for ${data.price}</button>
                <button class="btn btn-outline close-modal">Close</button>
            </div>
        `;
        
        modal.style.display = 'flex';
        modal.querySelector('#confirmEnroll').addEventListener('click', function() {
            alert(`You have successfully enrolled in ${data.title}! Redirecting to login...`);
            modal.style.display = 'none';
            window.location.href = 'login.html';
        });
    }
    closeModal.addEventListener('click', function() {
        modal.style.display = 'none';
    });
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
    const faqQuestions = document.querySelectorAll('.faq-question');
    
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const item = this.parentElement;
            item.classList.toggle('active');
        });
    });
});