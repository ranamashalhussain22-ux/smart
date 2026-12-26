import React, { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import '../css/homepage-react-tailwind.css';

const allowedTypes = new Set(['image/jpeg', 'image/png', 'image/webp']);
const maximumFileSize = 20 * 1024 * 1024;

function formatFileSize(bytes) {
    if (bytes >= 1024 * 1024) {
        return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
    }

    return `${Math.max(1, Math.round(bytes / 1024))} KB`;
}

function UploadPanel({ config }) {
    const fileInput = useRef(null);
    const [file, setFile] = useState(null);
    const [previewUrl, setPreviewUrl] = useState('');
    const [error, setError] = useState('');
    const [isDragging, setIsDragging] = useState(false);
    const [isUploading, setIsUploading] = useState(false);

    useEffect(() => {
        if (!file) {
            setPreviewUrl('');
            return undefined;
        }

        const objectUrl = URL.createObjectURL(file);
        setPreviewUrl(objectUrl);

        return () => URL.revokeObjectURL(objectUrl);
    }, [file]);

    function chooseFile(nextFile) {
        setError('');
        setIsUploading(false);

        if (!nextFile) return;

        if (!allowedTypes.has(nextFile.type)) {
            setFile(null);
            if (fileInput.current) fileInput.current.value = '';
            setError(config.copy.uploadTypeError);
            return;
        }

        if (nextFile.size > maximumFileSize) {
            setFile(null);
            if (fileInput.current) fileInput.current.value = '';
            setError(config.copy.uploadSizeError);
            return;
        }

        setFile(nextFile);
    }

    function handleDrop(event) {
        event.preventDefault();
        setIsDragging(false);

        const droppedFile = event.dataTransfer.files?.[0];
        if (!droppedFile) return;

        try {
            const transfer = new DataTransfer();
            transfer.items.add(droppedFile);
            if (fileInput.current) fileInput.current.files = transfer.files;
        } catch (transferError) {
            console.warn('[MashalStudio] Browser kon het gesleepte bestand niet aan het formulier koppelen.', transferError);
            setError(config.copy.uploadLinkError);
            return;
        }

        chooseFile(droppedFile);
    }

    function openPicker(event) {
        event?.stopPropagation();
        fileInput.current?.click();
    }

    function handleDropzoneKeyDown(event) {
        if (event.target !== event.currentTarget || !['Enter', ' '].includes(event.key)) return;

        event.preventDefault();
        openPicker();
    }

    function handleSubmit(event) {
        if (!file) {
            event.preventDefault();
            setError(config.copy.uploadRequiredError);
            fileInput.current?.click();
            return;
        }

        setIsUploading(true);
    }

    return (
        <form
            action={config.uploadUrl}
            className="mh-upload-card"
            encType="multipart/form-data"
            method="POST"
            onSubmit={handleSubmit}
        >
            <input name="_token" type="hidden" value={config.csrfToken} />
            <input
                ref={fileInput}
                accept="image/jpeg,image/png,image/webp"
                className="home:sr-only"
                id="homepage-image-input"
                name="image"
                onChange={(event) => chooseFile(event.target.files?.[0] || null)}
                type="file"
            />

            <div className="mh-upload-topline">
                <span className="mh-window-mark"><i /><i /><i /></span>
                <span>MASHAL STUDIO <span>/</span> {config.copy.newCanvas}</span>
                <span className="mh-secure-label"><b /> {config.copy.privateUpload}</span>
            </div>

            {config.messages.success && (
                <div className="mh-alert mh-alert-success" role="status">{config.messages.success}</div>
            )}
            {config.messages.error && (
                <div className="mh-alert mh-alert-error" role="alert">{config.messages.error}</div>
            )}
            {config.messages.validationErrors?.length > 0 && (
                <div className="mh-alert mh-alert-error" role="alert">
                    {config.messages.validationErrors.map((message, index) => <p key={`${index}-${message}`}>{message}</p>)}
                </div>
            )}
            {error && <div className="mh-alert mh-alert-error" role="alert">{error}</div>}

            <div
                aria-label={config.copy.selectImage}
                className={`mh-dropzone${isDragging ? ' is-dragging' : ''}${file ? ' has-file' : ''}`}
                onClick={() => fileInput.current?.click()}
                onDragEnter={(event) => { event.preventDefault(); setIsDragging(true); }}
                onDragLeave={(event) => {
                    if (!event.currentTarget.contains(event.relatedTarget)) setIsDragging(false);
                }}
                onDragOver={(event) => { event.preventDefault(); setIsDragging(true); }}
                onDrop={handleDrop}
                onKeyDown={handleDropzoneKeyDown}
                role="button"
                tabIndex={0}
            >
                {file && previewUrl ? (
                    <div className="mh-preview-layout">
                        <div className="mh-preview-image">
                            <img alt={`${config.copy.previewOf} ${file.name}`} src={previewUrl} />
                            <span className="mh-preview-tag">{file.type.split('/')[1].replace('jpeg', 'jpg').toUpperCase()} {config.copy.preview}</span>
                        </div>
                        <div className="mh-preview-info">
                            <span className="mh-upload-kicker">{config.copy.readyToStart}</span>
                            <strong title={file.name}>{file.name}</strong>
                            <span>{formatFileSize(file.size)} <i /> {config.copy.originalPreserved}</span>
                            <div className="mh-preview-actions">
                                <button className="mh-button mh-button-muted" onClick={openPicker} type="button">{config.copy.change}</button>
                                <button className="mh-button mh-button-primary" disabled={isUploading} onClick={(event) => event.stopPropagation()} type="submit">
                                    {isUploading ? config.copy.uploading : config.copy.openEditor} <span aria-hidden="true">↗</span>
                                </button>
                            </div>
                        </div>
                    </div>
                ) : (
                    <div className="mh-empty-state">
                        <div className="mh-upload-symbol" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeLinecap="round" strokeLinejoin="round" strokeWidth="1.5">
                                <path d="M12 16V4m0 0L7 9m5-5 5 5" />
                                <path d="M5 14v4a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-4" />
                            </svg>
                        </div>
                        <span className="mh-upload-kicker">{config.copy.nextProject}</span>
                        <h2>{config.copy.dropImage}.</h2>
                        <p>{config.copy.uploadHint}</p>
                        <button className="mh-button mh-button-primary" onClick={openPicker} type="button">
                            {config.copy.chooseImage} <span aria-hidden="true">↑</span>
                        </button>
                        <div className="mh-format-list">
                            <span>JPG</span><span>PNG</span><span>WEBP</span><i />                             <span>{config.copy.maxFileSize}</span>
                        </div>
                    </div>
                )}
            </div>

            <div className="mh-upload-foot">
                <span><b>01</b> {config.copy.chooseFile}</span>
                <span><b>02</b> {config.copy.editInStudio}</span>
                <span><b>03</b> {config.copy.saveVersion}</span>
            </div>
        </form>
    );
}

function ToolCard({ tool, index }) {
    return (
        <a className="mh-tool-row" href={tool.url}>
            <span className="mh-tool-row-index">0{index + 1}</span>
            <span className="mh-tool-row-icon" aria-hidden="true">{tool.icon}</span>
            <span className="mh-tool-row-copy">
                <span className="mh-tool-eyebrow">{tool.eyebrow}</span>
                <strong>{tool.name}</strong>
                <span className="mh-tool-row-description">{tool.description}</span>
            </span>
            <span className="mh-tool-row-cta">
                <span>{tool.openLabel}</span>
                <b aria-hidden="true">↗</b>
            </span>
        </a>
    );
}

function HomePage({ config }) {
    const slideIds = ['top', 'upload', 'tools', 'workflow', 'faq', 'final'];
    const pageRef = useRef(null);
    const [activeSlide, setActiveSlide] = useState(0);
    const accountUrl = config.isAuthenticated ? config.urls.library : config.urls.register;

    useEffect(() => {
        const siteHeader = document.querySelector('#studioHeader');

        if (!(siteHeader instanceof HTMLElement)) return undefined;

        const previousHeight = document.body.style.getPropertyValue('--mh-site-header-height');
        const updateHeaderHeight = () => {
            document.body.style.setProperty('--mh-site-header-height', `${Math.ceil(siteHeader.getBoundingClientRect().height)}px`);
        };

        updateHeaderHeight();

        if ('ResizeObserver' in window) {
            const observer = new ResizeObserver(updateHeaderHeight);
            observer.observe(siteHeader);

            return () => {
                observer.disconnect();
                if (previousHeight) {
                    document.body.style.setProperty('--mh-site-header-height', previousHeight);
                } else {
                    document.body.style.removeProperty('--mh-site-header-height');
                }
            };
        }

        window.addEventListener('resize', updateHeaderHeight);

        return () => {
            window.removeEventListener('resize', updateHeaderHeight);
            if (previousHeight) {
                document.body.style.setProperty('--mh-site-header-height', previousHeight);
            } else {
                document.body.style.removeProperty('--mh-site-header-height');
            }
        };
    }, []);

    useEffect(() => {
        const slides = pageRef.current?.querySelectorAll('.mh-slide');

        if (!slides?.length || !('IntersectionObserver' in window)) return undefined;

        const observer = new IntersectionObserver((entries) => {
            const mostVisible = entries
                .filter((entry) => entry.isIntersecting)
                .sort((first, second) => second.intersectionRatio - first.intersectionRatio)[0];

            if (mostVisible) {
                setActiveSlide(Number(mostVisible.target.dataset.slideIndex));
            }
        }, { threshold: [0.35, 0.6, 0.85] });

        slides.forEach((slide) => observer.observe(slide));

        return () => observer.disconnect();
    }, []);

    function moveToSlide(direction) {
        const nextIndex = (activeSlide + direction + slideIds.length) % slideIds.length;
        const slides = pageRef.current?.querySelectorAll('.mh-slide');
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        slides?.[nextIndex]?.scrollIntoView({
            behavior: reduceMotion ? 'auto' : 'smooth',
            block: 'start',
        });
    }

    return (
        <div className="mh-home" ref={pageRef}>
            <nav className="mh-deck-bar" aria-label="Presentatienavigatie">
                <div className="mh-deck-progress">
                    <span>STUDIO / PRESENTATIE</span>
                    <strong>0{activeSlide + 1}<i>/</i>0{slideIds.length}</strong>
                    <span className="mh-deck-track" aria-hidden="true">
                        <i style={{ width: `${((activeSlide + 1) / slideIds.length) * 100}%` }} />
                    </span>
                </div>
                <div className="mh-deck-controls">
                    <button aria-label="Vorige sectie" onClick={() => moveToSlide(-1)} type="button">←</button>
                    <button aria-label="Volgende sectie" onClick={() => moveToSlide(1)} type="button">→</button>
                </div>
            </nav>

            <section className="mh-slide mh-hero" data-slide-index="0" id="top">
                <div className="mh-hero-grid home:mx-auto home:w-full home:max-w-[1320px] home:px-6">
                    <div className="mh-hero-copy home:flex home:flex-col home:items-start">
                        <div className="mh-eyebrow"><span /> {config.copy.brandEyebrow}</div>
                        <h1>{config.copy.heroTitleStart}<br />{config.copy.heroTitlePrefix} <em>{config.copy.heroTitleEnd}</em></h1>
                        <p className="mh-hero-description">{config.copy.heroDescription}</p>
                        <div className="mh-hero-actions">
                            <a className="mh-button mh-button-primary" href="#upload">{config.copy.startWithImage} <span aria-hidden="true">↓</span></a>
                            {accountUrl && <a className="mh-button mh-button-outline" href={accountUrl}>{config.isAuthenticated ? config.copy.myLibrary : config.copy.createFreeAccount}</a>}
                        </div>
                        <div className="mh-trust-row">
                            <span><b>✓</b> JPG · PNG · WEBP</span>
                            <span><b>✓</b> Tot 20 MB</span>
                            <span><b>✓</b> {config.copy.originalIntact}</span>
                        </div>
                    </div>

                    <div className="mh-cover-art" aria-hidden="true">
                        <span className="mh-cover-art-index">IMAGE / 001</span>
                        <div className="mh-cover-art-frame">
                            <span>M</span>
                            <i />
                            <b />
                        </div>
                        <span className="mh-cover-art-caption">MAKE / KEEP / REPEAT</span>
                    </div>
                </div>
                <div className="mh-hero-bottom home:mx-auto home:w-full home:max-w-[1320px] home:px-6">
                    <span>{config.copy.independentWorkspace}</span>
                    <a href="#upload">{config.copy.startWithImage} <b aria-hidden="true">↓</b></a>
                </div>
            </section>

            <section className="mh-slide mh-upload-slide" data-slide-index="1" id="upload">
                <div className="mh-upload-slide-grid mh-section-shell home:mx-auto home:w-full home:max-w-[1320px] home:px-6">
                    <div className="mh-upload-intro">
                        <span className="mh-section-kicker">{config.copy.imageWorkspace}</span>
                        <h2>{config.copy.startWithImage}<br /><em>{config.copy.imageStudio}</em></h2>
                        <p>{config.copy.imageStudioDescription}</p>
                        <div className="mh-upload-specs">
                            <span>JPG / PNG / WEBP</span>
                            <span>{config.copy.maxFileSize}</span>
                            <span>{config.copy.originalIntact}</span>
                        </div>
                    </div>
                    <div className="mh-upload-stage">
                        <div className="mh-art-orbit mh-art-orbit-one" aria-hidden="true" />
                        <div className="mh-art-orbit mh-art-orbit-two" aria-hidden="true" />
                        <div className="mh-art-note mh-art-note-top"><span>01</span> {config.copy.makeSomethingGood}</div>
                        <UploadPanel config={config} />
                        <div className="mh-art-note mh-art-note-bottom"><span /> {config.copy.workspaceInFocus}</div>
                    </div>
                </div>
                <span className="mh-slide-index" aria-hidden="true">02 / UPLOAD</span>
            </section>

            <section className="mh-slide mh-tools-section" data-slide-index="2" id="tools">
                <div className="mh-section-shell home:mx-auto home:w-full home:max-w-[1320px] home:px-6">
                    <div className="mh-section-heading">
                        <div>
                            <span className="mh-section-kicker">{config.copy.studio}</span>
                            <h2>{config.copy.toolsTitle}<br /><em>{config.copy.toolsTitleEmphasis}</em></h2>
                        </div>
                        <p>{config.copy.toolsDescription}</p>
                    </div>
                    <div className="mh-tool-grid">
                        <a className="mh-tool-card mh-tool-card-featured home:flex home:flex-col" href="#upload">
                            <div className="mh-tool-card-top">
                                <span className="mh-tool-icon" aria-hidden="true">◇</span>
                                <span className="mh-tool-index">01</span>
                            </div>
                            <div className="mh-feature-art" aria-hidden="true"><span>MS</span><i /><b /></div>
                            <span className="mh-tool-eyebrow">{config.copy.imageWorkspace}</span>
                            <h3>{config.copy.imageStudio}</h3>
                            <p>{config.copy.imageStudioDescription}</p>
                            <span className="mh-tool-link">{config.copy.beginWithImage} <b aria-hidden="true">↗</b></span>
                        </a>
                        <div className="mh-tool-list">
                            {config.tools.map((tool, index) => <ToolCard key={tool.name} index={index + 1} tool={tool} />)}
                        </div>
                    </div>
                </div>
                <span className="mh-slide-index" aria-hidden="true">03 / STUDIO</span>
            </section>

            <section className="mh-slide mh-workflow-section" data-slide-index="3" id="workflow">
                <div className="mh-section-shell mh-workflow-layout home:mx-auto home:w-full home:max-w-[1320px] home:px-6">
                    <div className="mh-workflow-intro">
                        <span className="mh-section-kicker">{config.copy.clearFlow}</span>
                        <h2>{config.copy.workflowTitleStart}<br />{config.copy.workflowTitlePrefix} <em>{config.copy.workflowTitleEnd}</em></h2>
                        <p>{config.copy.workflowDescription}</p>
                        {config.urls.library && <a className="mh-text-link" href={config.urls.library}>{config.copy.viewLibrary} <span aria-hidden="true">↗</span></a>}
                    </div>
                    <div className="mh-workflow-steps">
                        <article><span>01</span><div><h3>{config.copy.startWithSource}</h3><p>{config.copy.chooseSourceDescription}</p></div><b aria-hidden="true">↗</b></article>
                        <article><span>02</span><div><h3>{config.copy.makeEdit}</h3><p>{config.copy.editDescription}</p></div><b aria-hidden="true">↗</b></article>
                        <article><span>03</span><div><h3>{config.copy.saveNewVersion}</h3><p>{config.copy.versionDescription}</p></div><b aria-hidden="true">↗</b></article>
                    </div>
                </div>
                <span className="mh-slide-index" aria-hidden="true">04 / PROCESS</span>
            </section>

            <section className="mh-slide mh-faq-section" data-slide-index="4" id="faq">
                <div className="mh-section-shell mh-faq-layout home:mx-auto home:w-full home:max-w-[1320px] home:px-6">
                    <div className="mh-faq-intro">
                        <span className="mh-section-kicker">{config.copy.goodToKnow}</span>
                        <h2>{config.copy.shortAndClear}<br /><em>{config.copy.clear}</em></h2>
                        <p>{config.copy.faqDescription}</p>
                    </div>
                    <div className="mh-faq-list">
                        <details open>
                            <summary>{config.copy.fileQuestion}<span aria-hidden="true">+</span></summary>
                            <p>{config.copy.fileAnswer}</p>
                        </details>
                        <details>
                            <summary>{config.copy.originalQuestion}<span aria-hidden="true">+</span></summary>
                            <p>{config.copy.originalAnswer}</p>
                        </details>
                        <details>
                            <summary>{config.copy.projectsQuestion}<span aria-hidden="true">+</span></summary>
                            <p>{config.copy.projectsAnswer}</p>
                        </details>
                    </div>
                </div>
                <span className="mh-slide-index" aria-hidden="true">05 / NOTES</span>
            </section>

            <section className="mh-slide mh-final-section" data-slide-index="5" id="final">
                <div className="mh-final-card home:mx-auto home:w-full home:max-w-[1320px] home:px-6">
                    <div className="mh-final-content">
                        <span className="mh-section-kicker">{config.copy.finalEyebrow}</span>
                        <h2>{config.copy.finalTitleStart}<br /><em>{config.copy.finalTitleEnd}</em></h2>
                        <p>{config.copy.finalDescription}</p>
                        <a className="mh-button mh-button-light" href="#upload">{config.copy.openImageStudio} <span aria-hidden="true">↗</span></a>
                    </div>
                    <div className="mh-final-mark" aria-hidden="true"><span>M</span><i /><b /></div>
                </div>
                <span className="mh-slide-index" aria-hidden="true">06 / NEXT</span>
            </section>
        </div>
    );
}

const rootElement = document.getElementById('homepage-react-root');
const configElement = document.getElementById('homepage-react-data');

if (rootElement && configElement) {
    try {
        const config = JSON.parse(configElement.textContent);
        createRoot(rootElement).render(<HomePage config={config} />);
    } catch (error) {
        console.error('[MashalStudio] Homepage React kon niet worden gestart.', error);
    }
}
