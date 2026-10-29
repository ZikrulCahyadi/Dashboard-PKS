import React from 'react';
import { interpolate, spring, useCurrentFrame, useVideoConfig } from 'remotion';
import { Card } from './Card';
import { KpiCompositionProps } from './types';

export const KpiCardsComposition: React.FC<KpiCompositionProps> = ({
  title,
  subtitle,
  cards,
}) => {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();

  // Header animation
  const headerEntrance = spring({
    frame,
    fps,
    config: { damping: 15, mass: 0.9, stiffness: 90 },
  });

  const headerOpacity = interpolate(frame, [0, 15], [0, 1], {
    extrapolateLeft: 'clamp',
    extrapolateRight: 'clamp',
  });
  const headerTranslateY = interpolate(headerEntrance, [0, 1], [-30, 0]);

  return (
    <div
      style={{
        flex: 1,
        backgroundColor: '#092520',
        backgroundImage: 'radial-gradient(ellipse at 50% 20%, #134e48 0%, #061c18 100%)',
        padding: '60px 80px',
        display: 'flex',
        flexDirection: 'column',
        justifyContent: 'space-between',
        fontFamily: 'Inter, system-ui, -apple-system, sans-serif',
        color: '#ffffff',
        width: '100%',
        height: '100%',
        boxSizing: 'border-box',
      }}
    >
      {/* Top Header */}
      <div
        style={{
          opacity: headerOpacity,
          transform: `translateY(${headerTranslateY}px)`,
          display: 'flex',
          justifyContent: 'space-between',
          alignItems: 'flex-end',
          borderBottom: '1px solid rgba(255, 255, 255, 0.12)',
          paddingBottom: '24px',
        }}
      >
        <div>
          <div style={{ display: 'flex', alignItems: 'center', gap: '12px', marginBottom: '8px' }}>
            <span
              style={{
                backgroundColor: '#10b981',
                width: '10px',
                height: '10px',
                borderRadius: '9999px',
                boxShadow: '0 0 12px #10b981',
                display: 'inline-block',
              }}
            />
            <span
              style={{
                fontSize: '13px',
                fontWeight: 800,
                letterSpacing: '0.15em',
                color: '#6ee7b7',
                textTransform: 'uppercase',
              }}
            >
              PKS LIMPAH SEJAHTERA • MILL PERFORMANCE
            </span>
          </div>
          <h1
            style={{
              margin: '0',
              fontSize: '40px',
              fontWeight: 900,
              letterSpacing: '-0.02em',
              color: '#ffffff',
            }}
          >
            {title}
          </h1>
          <p
            style={{
              margin: '6px 0 0 0',
              fontSize: '16px',
              color: '#94a3b8',
              fontWeight: 500,
            }}
          >
            {subtitle}
          </p>
        </div>

        {/* Live Indicator */}
        <div
          style={{
            display: 'flex',
            alignItems: 'center',
            gap: '8px',
            backgroundColor: 'rgba(255, 255, 255, 0.08)',
            padding: '8px 16px',
            borderRadius: '9999px',
            border: '1px solid rgba(255, 255, 255, 0.15)',
          }}
        >
          <span style={{ fontSize: '13px', fontWeight: 700, color: '#f8fafc' }}>
            📊 7 Parameter Lab
          </span>
        </div>
      </div>

      {/* Grid of 7 Cards (CPO 3 + Kernel 4) */}
      <div
        style={{
          display: 'grid',
          gridTemplateColumns: 'repeat(7, 1fr)',
          gap: '18px',
          marginTop: '40px',
          marginBottom: '20px',
        }}
      >
        {cards.map((card, idx) => (
          <Card key={card.id} card={card} index={idx} />
        ))}
      </div>

      {/* Bottom Footer Note */}
      <div
        style={{
          display: 'flex',
          justifyContent: 'space-between',
          alignItems: 'center',
          borderTop: '1px solid rgba(255, 255, 255, 0.08)',
          paddingTop: '18px',
          fontSize: '13px',
          color: '#64748b',
        }}
      >
        <span>*Sumber Data: Baris 40 Sheet Lab Laporan Harian Pabrik (LHP)</span>
        <span style={{ color: '#94a3b8', fontWeight: 600 }}>Generated with Remotion Engine</span>
      </div>
    </div>
  );
};
