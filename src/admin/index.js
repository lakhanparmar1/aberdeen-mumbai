import { createRoot, render, useState, useRef } from '@wordpress/element';
import './admin.css';

let uidCounter = 1;

function createSection( data = {}, startCollapsed = false ) {
	return {
		uid: `section-${ Date.now() }-${ uidCounter++ }`,
		title: typeof data.title === 'string' ? data.title : '',
		description: typeof data.description === 'string' ? data.description : '',
		image_id: Number.isFinite( Number( data.image_id ) ) ? Number( data.image_id ) : 0,
		image_url: typeof data.image_url === 'string' ? data.image_url : '',
		collapsed: startCollapsed,
	};
}

function serializeSections( sections ) {
	return JSON.stringify(
		sections.map( ( { title, description, image_id, image_url } ) => ( {
			title,
			description,
			image_id,
			image_url,
		} ) )
	);
}

function openMediaPicker( onSelect ) {
	if ( ! window.wp || ! window.wp.media ) {
		return;
	}

	const frame = window.wp.media( {
		title: 'Select Section Image',
		button: {
			text: 'Use this image',
		},
		library: {
			type: 'image',
		},
		multiple: false,
	} );

	frame.on( 'select', () => {
		const attachment = frame.state().get( 'selection' ).first().toJSON();
		const preferredUrl =
			attachment.sizes && attachment.sizes.medium
				? attachment.sizes.medium.url
				: attachment.url;

		onSelect( {
			image_id: attachment.id || 0,
			image_url: preferredUrl || '',
		} );
	} );

	frame.open();
}

function ProgramMetaApp( { initialData } ) {
	const [ academicYear, setAcademicYear ] = useState(
		initialData.academic_year || ''
	);
	const [ duration, setDuration ] = useState( initialData.duration || '' );
	const [ sections, setSections ] = useState( () =>
		Array.isArray( initialData.content_sections )
			? initialData.content_sections.map( ( row ) =>
					createSection( row, false )
			  )
			: []
	);
	const [ dragIndex, setDragIndex ] = useState( null );
	const [ dragOverIndex, setDragOverIndex ] = useState( null );
	const dragItemRef = useRef( null );

	const updateSection = ( uid, patch ) => {
		setSections( ( prev ) =>
			prev.map( ( item ) =>
				item.uid === uid ? { ...item, ...patch } : item
			)
		);
	};

	const addSection = () => {
		setSections( ( prev ) => [ ...prev, createSection( {}, false ) ] );
	};

	const removeSection = ( uid ) => {
		setSections( ( prev ) => prev.filter( ( item ) => item.uid !== uid ) );
	};

	const moveSection = ( fromIndex, toIndex ) => {
		if (
			fromIndex === toIndex ||
			fromIndex < 0 ||
			toIndex < 0 ||
			fromIndex >= sections.length ||
			toIndex >= sections.length
		) {
			return;
		}

		setSections( ( prev ) => {
			const next = [ ...prev ];
			const [ moved ] = next.splice( fromIndex, 1 );
			next.splice( toIndex, 0, moved );
			return next;
		} );
	};

	const toggleCollapseAll = ( collapsed ) => {
		setSections( ( prev ) => prev.map( ( item ) => ( { ...item, collapsed } ) ) );
	};

	const handleDragStart = ( index, event ) => {
		dragItemRef.current = index;
		setDragIndex( index );
		if ( event.dataTransfer ) {
			event.dataTransfer.effectAllowed = 'move';
			event.dataTransfer.setData( 'text/plain', String( index ) );
		}
	};

	const handleDragOver = ( index, event ) => {
		event.preventDefault();
		if ( event.dataTransfer ) {
			event.dataTransfer.dropEffect = 'move';
		}
		if ( dragOverIndex !== index ) {
			setDragOverIndex( index );
		}
	};

	const handleDrop = ( index, event ) => {
		event.preventDefault();
		const fromIndex = dragItemRef.current;
		if ( fromIndex !== null && fromIndex !== index ) {
			moveSection( fromIndex, index );
		}
		dragItemRef.current = null;
		setDragIndex( null );
		setDragOverIndex( null );
	};

	const handleDragEnd = () => {
		dragItemRef.current = null;
		setDragIndex( null );
		setDragOverIndex( null );
	};

	const handlePickImage = ( uid ) => {
		openMediaPicker( ( media ) => {
			updateSection( uid, media );
		} );
	};

	const handleRemoveImage = ( uid ) => {
		updateSection( uid, { image_id: 0, image_url: '' } );
	};

	const hasAnyExpanded = sections.some( ( item ) => ! item.collapsed );

	return (
		<div className="am-panel">
			{ /* Hidden inputs synced to React state for standard post save. */ }
			<input
				type="hidden"
				name="aberdeen_academic_year"
				value={ academicYear }
			/>
			<input type="hidden" name="aberdeen_duration" value={ duration } />
			<input
				type="hidden"
				name="aberdeen_content_sections"
				value={ serializeSections( sections ) }
			/>

			<div className="am-section-block">
				<div className="am-block-header">
					<div>
						<h3 className="am-block-title">Core Metadata</h3>
						<p className="am-block-subtitle">
							Displayed on the reusable Program Card and Program Detail page.
						</p>
					</div>
				</div>

				<div className="am-grid-two">
					<div className="am-field">
						<label className="am-label" htmlFor="am-academic-year">
							Academic Year
						</label>
						<input
							id="am-academic-year"
							type="text"
							className="am-input"
							placeholder="e.g. 2025-26"
							value={ academicYear }
							onChange={ ( event ) =>
								setAcademicYear( event.target.value )
							}
						/>
						<span className="am-help">
							Intake session shown on cards and programme overview.
						</span>
					</div>

					<div className="am-field">
						<label className="am-label" htmlFor="am-duration">
							Duration
						</label>
						<input
							id="am-duration"
							type="text"
							className="am-input"
							placeholder="e.g. 3 Years"
							value={ duration }
							onChange={ ( event ) =>
								setDuration( event.target.value )
							}
						/>
						<span className="am-help">
							Expected length of study (e.g. 3 Years, 1 Year Full-Time).
						</span>
					</div>
				</div>
			</div>

			<div className="am-section-block am-section-block--repeater">
				<div className="am-block-header">
					<div>
						<h3 className="am-block-title">
							Content Sections
							<span className="am-count-badge">
								{ sections.length }
							</span>
						</h3>
						<p className="am-block-subtitle">
							Drag cards or use arrows to reorder sections rendered on the detail page.
						</p>
					</div>

					<div className="am-header-actions">
						{ sections.length > 0 && (
							<button
								type="button"
								className="am-btn am-btn--ghost"
								onClick={ () =>
									toggleCollapseAll( hasAnyExpanded )
								}
							>
								{ hasAnyExpanded ? 'Collapse All' : 'Expand All' }
							</button>
						) }
						<button
							type="button"
							className="am-btn am-btn--primary"
							onClick={ addSection }
						>
							+ Add Section
						</button>
					</div>
				</div>

				{ sections.length === 0 ? (
					<div className="am-empty-state">
						<p className="am-empty-title">
							No content sections added yet
						</p>
						<p className="am-empty-text">
							Add structured sections such as Overview, Curriculum, or Entry Requirements.
						</p>
						<button
							type="button"
							className="am-btn am-btn--primary"
							onClick={ addSection }
						>
							+ Add First Section
						</button>
					</div>
				) : (
					<div className="am-repeater-list">
						{ sections.map( ( section, index ) => {
							const isDragging = dragIndex === index;
							const isDragOver =
								dragOverIndex === index && dragIndex !== index;
							const cardClasses = [
								'am-card',
								section.collapsed ? 'am-card--collapsed' : '',
								isDragging ? 'am-card--dragging' : '',
								isDragOver ? 'am-card--drag-over' : '',
							]
								.filter( Boolean )
								.join( ' ' );

							return (
								<div
									key={ section.uid }
									className={ cardClasses }
									draggable
									onDragStart={ ( event ) =>
										handleDragStart( index, event )
									}
									onDragOver={ ( event ) =>
										handleDragOver( index, event )
									}
									onDrop={ ( event ) =>
										handleDrop( index, event )
									}
									onDragEnd={ handleDragEnd }
								>
									<div className="am-card-header">
										<div className="am-card-heading">
											<span
												className="am-drag-handle"
												title="Drag to reorder"
												aria-hidden="true"
											>
												&#8942;&#8942;
											</span>
											<span className="am-card-index">
												{ String( index + 1 ).padStart(
													2,
													'0'
												) }
											</span>
											<span className="am-card-title">
												{ section.title.trim() !== ''
													? section.title
													: `Untitled Section ${
															index + 1
													  }` }
											</span>
										</div>

										<div className="am-card-controls">
											<button
												type="button"
												className="am-icon-btn"
												onClick={ () =>
													moveSection(
														index,
														index - 1
													)
												}
												disabled={ index === 0 }
												title="Move up"
												aria-label={ `Move section ${
													index + 1
												} up` }
											>
												&#8593;
											</button>
											<button
												type="button"
												className="am-icon-btn"
												onClick={ () =>
													moveSection(
														index,
														index + 1
													)
												}
												disabled={
													index ===
													sections.length - 1
												}
												title="Move down"
												aria-label={ `Move section ${
													index + 1
												} down` }
											>
												&#8595;
											</button>
											<button
												type="button"
												className="am-icon-btn"
												onClick={ () =>
													updateSection(
														section.uid,
														{
															collapsed:
																! section.collapsed,
														}
													)
												}
												aria-expanded={
													! section.collapsed
												}
												title={
													section.collapsed
														? 'Expand section'
														: 'Collapse section'
												}
												aria-label={
													section.collapsed
														? `Expand section ${
																index + 1
														  }`
														: `Collapse section ${
																index + 1
														  }`
												}
											>
												{ section.collapsed
													? '\u25BC'
													: '\u25B2' }
											</button>
											<button
												type="button"
												className="am-icon-btn am-icon-btn--danger"
												onClick={ () =>
													removeSection( section.uid )
												}
												title="Remove section"
												aria-label={ `Remove section ${
													index + 1
												}` }
											>
												&#10005;
											</button>
										</div>
									</div>

									{ ! section.collapsed && (
										<div className="am-card-body">
											<div className="am-card-fields">
												<div className="am-field">
													<label
														className="am-label"
														htmlFor={ `${ section.uid }-title` }
													>
														Section Title
													</label>
													<input
														id={ `${ section.uid }-title` }
														type="text"
														className="am-input"
														placeholder="e.g. Programme Overview"
														value={ section.title }
														onChange={ ( event ) =>
															updateSection(
																section.uid,
																{
																	title: event
																		.target
																		.value,
																}
															)
														}
													/>
												</div>

												<div className="am-field">
													<label
														className="am-label"
														htmlFor={ `${ section.uid }-desc` }
													>
														Description
													</label>
													<textarea
														id={ `${ section.uid }-desc` }
														className="am-textarea"
														rows={ 4 }
														placeholder="Write concise details for this section…"
														value={
															section.description
														}
														onChange={ ( event ) =>
															updateSection(
																section.uid,
																{
																	description:
																		event
																			.target
																			.value,
																}
															)
														}
													/>
												</div>
											</div>

											<div className="am-card-media">
												<span className="am-label">
													Optional Image
												</span>
												{ section.image_url ? (
													<div className="am-media-preview">
														<img
															src={
																section.image_url
															}
															alt={
																section.title ||
																`Section ${
																	index + 1
																} preview`
															}
														/>
														<div className="am-media-actions">
															<button
																type="button"
																className="am-btn am-btn--secondary am-btn--sm"
																onClick={ () =>
																	handlePickImage(
																		section.uid
																	)
																}
															>
																Replace
															</button>
															<button
																type="button"
																className="am-btn am-btn--danger-ghost am-btn--sm"
																onClick={ () =>
																	handleRemoveImage(
																		section.uid
																	)
																}
															>
																Remove
															</button>
														</div>
													</div>
												) : (
													<button
														type="button"
														className="am-media-dropzone"
														onClick={ () =>
															handlePickImage(
																section.uid
															)
														}
													>
														<span className="am-media-icon">
															+
														</span>
														<span>
															Choose Image
														</span>
													</button>
												) }
											</div>
										</div>
									) }
								</div>
							);
						} ) }
					</div>
				) }
			</div>
		</div>
	);
}

function mountProgramMetaApp() {
	const container = document.getElementById( 'aberdeen-program-meta-root' );
	if ( ! container ) {
		return;
	}

	let initialData = {};
	try {
		const raw = container.getAttribute( 'data-initial' );
		if ( raw ) {
			initialData = JSON.parse( raw );
		}
	} catch ( error ) {
		initialData = {};
	}

	const element = <ProgramMetaApp initialData={ initialData } />;

	if ( typeof createRoot === 'function' ) {
		createRoot( container ).render( element );
	} else {
		render( element, container );
	}
}

if ( document.readyState === 'loading' ) {
	document.addEventListener( 'DOMContentLoaded', mountProgramMetaApp );
} else {
	mountProgramMetaApp();
}
