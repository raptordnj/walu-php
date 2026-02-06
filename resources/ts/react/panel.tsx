import React, { useEffect, useMemo, useState } from 'react';

const signals = [
  { label: 'Latency', value: '12ms', tone: 'mint' },
  { label: 'Queue', value: '2', tone: 'amber' },
  { label: 'Region', value: 'us-east-1', tone: 'sky' },
];

const waves = ['Calm', 'Focused', 'Sharp', 'Bright'];

export const ReactPanel = () => {
  const [tick, setTick] = useState(0);
  const [time, setTime] = useState(new Date());

  useEffect(() => {
    const timer = setInterval(() => {
      setTick((t) => t + 1);
      setTime(new Date());
    }, 1000);

    return () => clearInterval(timer);
  }, []);

  const mood = useMemo(() => waves[tick % waves.length], [tick]);

  return (
    <div className="panel panel-react">
      <div className="panel-title">React Flow</div>
      <div className="panel-subtitle">Live signals stitched into one view.</div>

      <div className="panel-grid">
        {signals.map((item) => (
          <div key={item.label} className={`chip chip-${item.tone}`}>
            <span>{item.label}</span>
            <strong>{item.value}</strong>
          </div>
        ))}
      </div>

      <div className="panel-footer">
        <div>
          <div className="panel-kicker">Runtime mood</div>
          <div className="panel-mood">{mood}</div>
        </div>
        <div className="panel-time">{time.toLocaleTimeString()}</div>
      </div>
    </div>
  );
};
