import React from 'react';
import { interpolate, spring, useCurrentFrame, useVideoConfig } from 'remotion';
import { KpiCardData } from './types';

interface CardProps {
  card: KpiCardData;
  index: number;
}

export const Card: React.FC<CardProps> = ({ card, index }) => {
  const frame = useCurrentFrame();
  const { fps } = useVideoConfig();

  // Stagger entry: each card enters 6 frames after the previous
  const delay = 15 + index * 6;

  // Spring animation for entrance
  const entrance = spring({
    frame: frame - delay,
    fps,
    config: {
      damping: 14,
      mass: 0.8,
      stiffness: 100,
    },
  });

  const opacity = interpolate(frame - delay, [0, 10], [0, 1], {
    extrapolateLeft: 'clamp',
    extrapolateRight: 'clamp',
  });

  const translateY = interpolate(entrance, [0, 1], [40, 0]);
  const scale = interpolate(entrance, [0, 1], [0.85, 1]);

  // Rolling counter number animation (starts after card appears)
  const countStart = delay + 5;
  const countDuration = 35; // ~0.6 seconds of rolling
  const rawValue = interpolate(
    frame,
    [countStart, countStart + countDuration],
    [0, card.nilai] as number[],
    {
      extrapolateLeft: 'clamp',
      extrapolateRight: 'clamp',
    }
  ) as unknown as number;

  const formattedValue = rawValue.toFixed(2).replace('.', ',');

  // Badge pop-in animation (appears right when counter finishes)
  const badgeStart = countStart + countDuration - 5;
  const badgeSpring = spring({
    frame: frame - badgeStart,
    fps,
    config: {
      damping: 10,
      mass: 0.5,
      stiffness: 160,
    },
  });

  const badgeScale = interpolate(badgeSpring, [0, 1], [0, 1]);

  const isCpo = card.komoditas === 'CPO';
  const tagBg = isCpo ? '#ccfbf1' : '#fef3c7';
  const tagText = isCpo ? '#0f766e' : '#b45309';

  return (
    <div
      style={{
        opacity,
        transform: `translateY(${translateY}px) scale(${scale})`,
        backgroundColor: '#ffffff',
        borderRadius: '16px',
        padding: '24px 20px',
        boxShadow: '0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04)',
        border: '1px solid rgba(226, 232, 240, 0.9)',
        display: 'flex',
        flexDirection: 'column',
        justifyContent: 'space-between',
        height: '100%',
        minHeight: '210px',
        boxSizing: 'border-box',
        transition: 'box-shadow 0.2s ease',
      }}
    >
      <div>
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '12px' }}>
          <span
            style={{
              backgroundColor: tagBg,
              color: tagText,
              padding: '3px 10px',
              borderRadius: '6px',
              fontSize: '12px',
              fontWeight: 800,
              letterSpacing: '0.05em',
            }}
          >
            {card.komoditas}
          </span>
          <span style={{ fontSize: '12px', color: '#94a3b8', fontWeight: 600 }}>
            Std: {card.operator} {card.standar.toFixed(2).replace('.', ',')}%
          </span>
        </div>

        <h4
          style={{
            margin: '0',
            fontSize: '16px',
            fontWeight: 800,
            color: '#1e293b',
            lineHeight: 1.3,
          }}
        >
          {card.nama}
        </h4>
      </div>

      <div style={{ marginTop: '16px' }}>
        <div style={{ display: 'flex', alignItems: 'baseline', gap: '4px' }}>
          <span
            style={{
              fontSize: '36px',
              fontWeight: 900,
              color: '#0f172a',
              fontFamily: 'monospace',
              letterSpacing: '-0.03em',
            }}
          >
            {formattedValue}
          </span>
          <span style={{ fontSize: '18px', fontWeight: 700, color: '#64748b' }}>%</span>
        </div>

        <div
          style={{
            display: 'flex',
            justifyContent: 'space-between',
            alignItems: 'center',
            marginTop: '12px',
            paddingTop: '12px',
            borderTop: '1px solid #f1f5f9',
          }}
        >
          <span style={{ fontSize: '12px', color: '#64748b', fontWeight: 500 }}>Status Mutu</span>
          <span
            style={{
              transform: `scale(${badgeScale})`,
              transformOrigin: 'center right',
              backgroundColor: card.isGood ? '#ecfdf5' : '#fff1f2',
              color: card.isGood ? '#059669' : '#e11d48',
              border: `1px solid ${card.isGood ? '#a7f3d0' : '#fecdd3'}`,
              fontWeight: 800,
              fontSize: '12px',
              padding: '3px 10px',
              borderRadius: '9999px',
              letterSpacing: '0.04em',
            }}
          >
            {card.isGood ? '✓ OK' : '⚠ OVER'}
          </span>
        </div>
      </div>
    </div>
  );
};
